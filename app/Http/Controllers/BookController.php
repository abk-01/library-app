<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCate;
use Illuminate\Http\Request;
use Illuminate\Encryption\MissingAppKeyException;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageGenerator;
use Illuminate\Support\Facades\Schema;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $categories = BookCate::all();

        $query = Book::with('category');

        // search by title or author
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%");
            });
        }

        // filter by category
        if ($request->filled('category_id')) {
            $query->where('book_cate_id', $request->category_id);
        }

        // paginate results (10 per page)
        $books = $query->orderBy('title')->paginate(10);

        // Find any out-of-stock books to notify admin
        $outOfStock = Book::where('stock', '<=', 0)->orderBy('title')->get(['id','title']);

        return view('books.index', compact('books', 'categories', 'outOfStock'));
    }

    public function create()
    {
        $categories = BookCate::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required',
            'author'        => 'required',
            'price'         => 'required|numeric',
            'stock'         => 'required|integer',
            'book_cate_id'  => 'required|exists:book_cate,id',
        ]);

        // Try to create the book and handle any unexpected exceptions so we can
        // return a friendly error message instead of a fatal exception.
        try {
            $data = $request->only(['title', 'author', 'price', 'stock', 'book_cate_id']);
            // Only set legacy/alternate column if it actually exists in the DB schema.
            if (Schema::hasColumn('books', 'book_category_id')) {
                if (!array_key_exists('book_category_id', $data)) {
                    $data['book_category_id'] = $data['book_cate_id'] ?? null;
                }
            }

            $book = Book::create($data);
            // If OPENAI_API_KEY is set, try to generate an AI image (PNG); otherwise save SVG.
            try {
                $aiPath = null;
                if (env('OPENAI_API_KEY')) {
                    $generator = new ImageGenerator();
                    $aiPath = $generator->generateForBook($book);
                }

                if (! $aiPath) {
                    $svg = $book->coverSvgRaw(240, 320);
                    Storage::disk('public')->put('covers/book_' . $book->id . '.svg', $svg);
                }
            } catch (Throwable $e) {
                Log::warning('Failed to save cover: ' . $e->getMessage());
            }
        } catch (Throwable $e) {
            Log::error('Book create failed: ' . $e->getMessage(), ['exception' => $e]);

            try {
                return redirect()->back()->with('error', 'Unable to save the book. See logs for details.');
            } catch (MissingAppKeyException $me) {
                return redirect(url()->previous() . '?error=' . urlencode('Unable to save the book.'));
            }
        }

        // Redirect to home with success message; fall back to query param if sessions fail
        try {
            return redirect('/')->with('success', 'Book created successfully.');
        } catch (MissingAppKeyException $e) {
            return redirect('/?success=' . urlencode('Book created successfully.'));
        }
    }

    public function edit(Book $book)
    {
        $categories = BookCate::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Show simple user dashboard where users can buy books.
     */
    public function userDashboard(Request $request)
    {
        $query = Book::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%");
            });
        }

        $books = $query->orderBy('title')->paginate(12);

        return view('dashboard', compact('books'));
    }

    /**
     * Buy a book: decrement stock atomically and return to dashboard.
     */
    public function buy(Request $request, Book $book)
    {
        // fast-fail if out of stock
        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Book is out of stock.');
        }

        try {
            $newStock = DB::transaction(function () use ($book) {
                // refresh the model and ensure stock is still available
                $book->refresh();
                if ($book->stock <= 0) {
                    throw new \RuntimeException('Out of stock');
                }
                // decrement safely and return new stock
                $book->decrement('stock', 1);
                $book->refresh();
                return $book->stock;
            });

            if (isset($newStock) && $newStock === 0) {
                try {
                    return redirect()->route('dashboard')->with('warning', 'Purchase successful — this book is now out of stock.');
                } catch (MissingAppKeyException $e) {
                    return redirect(route('dashboard') . '?warning=' . urlencode('Purchase successful — this book is now out of stock.'));
                }
            }

            return redirect()->route('dashboard')->with('success', 'Purchase successful. Stock updated.');
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', 'Unable to purchase: ' . $e->getMessage());
        } catch (MissingAppKeyException $e) {
            // fallback to query param if sessions are unavailable
            return redirect(route('dashboard') . '?success=' . urlencode('Purchase successful. Stock updated.'));
        } catch (Throwable $e) {
            Log::error('Purchase failed: ' . $e->getMessage(), ['exception' => $e, 'book_id' => $book->id]);
            return redirect()->back()->with('error', 'Purchase failed. See logs.');
        }
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'         => 'required',
            'author'        => 'required',
            'price'         => 'required|numeric',
            'stock'         => 'required|integer',
            'book_cate_id'  => 'required|exists:book_cate,id',
        ]);

        $data = $request->only(['title', 'author', 'price', 'stock', 'book_cate_id']);
        if (Schema::hasColumn('books', 'book_category_id')) {
            if (!array_key_exists('book_category_id', $data)) {
                $data['book_category_id'] = $data['book_cate_id'] ?? null;
            }
        }

        try {
            $book->update($data);
            $book->refresh();

            // regenerate and save svg cover when book is updated
            try {
                $aiPath = null;
                if (env('OPENAI_API_KEY')) {
                    $generator = new ImageGenerator();
                    $aiPath = $generator->generateForBook($book);
                }

                if (! $aiPath) {
                    $svg = $book->coverSvgRaw(240, 320);
                    Storage::disk('public')->put('covers/book_' . $book->id . '.svg', $svg);
                }
            } catch (Throwable $e) {
                Log::warning('Failed to update cover: ' . $e->getMessage());
            }

            if ($book->stock === 0) {
                try {
                    return redirect()->route('books.index')
                        ->with('warning', 'Book updated — stock is zero (out of stock).');
                } catch (MissingAppKeyException $e) {
                    return redirect(route('books.index') . '?warning=' . urlencode('Book updated — stock is zero (out of stock).'));
                }
            }

            return redirect()->route('books.index')
                ->with('success', 'Book updated successfully.');
        } catch (MissingAppKeyException $e) {
            return redirect(route('books.index') . '?success=' . urlencode('Book updated successfully.'));
        }
    }

    /**
     * Regenerate cover for a book (AI if available, otherwise SVG fallback).
     * Responds with JSON { url: '<public asset url>' }
     */
    public function regenerateCover(Request $request, Book $book)
    {
        try {
            $aiPath = null;
            if (env('OPENAI_API_KEY')) {
                $generator = new ImageGenerator();
                $aiPath = $generator->generateForBook($book);
            }

            if ($aiPath && Storage::disk('public')->exists($aiPath)) {
                $url = asset('storage/' . $aiPath);
            } else {
                $svg = $book->coverSvgRaw(240, 320);
                $path = 'covers/book_' . $book->id . '.svg';
                Storage::disk('public')->put($path, $svg);
                $url = asset('storage/' . $path);
            }

            return response()->json(['url' => $url]);
        } catch (Throwable $e) {
            Log::error('Regenerate cover failed: ' . $e->getMessage(), ['book_id' => $book->id]);
            return response()->json(['error' => 'Failed to regenerate cover'], 500);
        }
    }

    /**
     * Adjust stock quickly via AJAX. Expects 'delta' integer in POST.
     * Returns JSON { stock: <new_stock> }
     */
    public function adjustStock(Request $request, Book $book)
    {
        $request->validate(['delta' => 'required|integer']);
        $delta = (int) $request->delta;

        try {
            $new = DB::transaction(function () use ($book, $delta) {
                $book->refresh();
                $newStock = max(0, $book->stock + $delta);
                $book->stock = $newStock;
                $book->save();
                return $newStock;
            });

            return response()->json(['stock' => $new, 'out_of_stock' => ($new === 0)]);
        } catch (Throwable $e) {
            Log::error('Adjust stock failed: ' . $e->getMessage(), ['book_id' => $book->id, 'delta' => $delta]);
            return response()->json(['error' => 'Failed to adjust stock'], 500);
        }
    }

    /**
     * Return a preview SVG generated from the given fields (title/author/category).
     * Accepts optional query params: title, author, book_cate_id.
     */
    public function previewSvg(Request $request, Book $book)
    {
        $title = $request->query('title', $book->title);
        $author = $request->query('author', $book->author);
        // set temporary attributes on the model
        $temp = clone $book;
        $temp->title = $title;
        $temp->author = $author;

        try {
            $svg = $temp->coverSvgRaw(240, 320);
            return response()->json(['svg' => $svg]);
        } catch (Throwable $e) {
            Log::warning('Preview SVG failed: ' . $e->getMessage());
            return response()->json(['error' => 'Preview generation failed'], 500);
        }
    }

    public function destroy(Book $book)
    {
        $book->delete();

        try {
            return redirect()->route('books.index')
                ->with('success', 'Book deleted successfully.');
        } catch (MissingAppKeyException $e) {
            return redirect(route('books.index') . '?success=' . urlencode('Book deleted successfully.'));
        }
    }
}
