<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookIssued;

class BorrowController extends Controller
{
    // show form to issue a book
    public function create(Book $book)
    {
        $users = User::all();
        return view('borrow.create', compact('book', 'users'));
    }

    // store issuance
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        if ($book->stock <= 0) {
            return redirect()->route('books.index')
                ->with('error', 'Book is out of stock.');
        }

        // Determine user: existing or create new temporary user
        if ($request->filled('user_id')) {
            $user = User::find($request->user_id);
        } else {
            // create a lightweight user record if name+email provided
            $user = User::create([
                'name' => $request->input('name', 'Member'),
                'email' => $request->input('email', 'no-reply@example.com'),
                'password' => null,
            ]);
        }

        BorrowRecord::create([
            'user_id'    => $user->id,
            'book_id'    => $book->id,
            'issued_at'  => Carbon::now(),
            'returned_at'=> null,
        ]);

        $book->decrement('stock');

        // send notification email to member (best-effort)
        try {
            if (!empty($user->email)) {
                Mail::to($user->email)->send(new BookIssued($book, $user));
            }
        } catch (\Throwable $e) {
            // log but do not fail the issuance
            logger()->warning('Failed to send issue email: ' . $e->getMessage());
        }

        $message = $book->stock == 0
            ? 'Book issued. Now it is out of stock.'
            : 'Book issued successfully.';

        return redirect()->route('books.index')
            ->with('success', $message);
    }

    // show form to return a book
    public function returnForm(BorrowRecord $borrowRecord)
    {
        if ($borrowRecord->returned_at) {
            return redirect()->route('books.index')
                ->with('error', 'This book is already returned.');
        }

        return view('borrow.return', compact('borrowRecord'));
    }

    // process return
    public function returnSubmit(BorrowRecord $borrowRecord)
    {
        if ($borrowRecord->returned_at) {
            return redirect()->route('books.index')
                ->with('error', 'This book is already returned.');
        }

        $borrowRecord->update([
            'returned_at' => now(),
        ]);

        $borrowRecord->book->increment('stock');

        return redirect()->route('books.index')
            ->with('success', 'Book returned successfully.');
    }
}
