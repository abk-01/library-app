<?php

namespace App\Mail;

use App\Models\Book;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookIssued extends Mailable
{
    use Queueable, SerializesModels;

    public Book $book;
    public User $user;

    /**
     * Create a new message instance.
     */
    public function __construct(Book $book, User $user)
    {
        $this->book = $book;
        $this->user = $user;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your book has been issued')
                    ->view('emails.book_issued')
                    ->with(['book' => $this->book, 'user' => $this->user]);
    }
}
