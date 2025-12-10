<p>Hi {{ $user->name }},</p>

<p>This is to let you know that the book "<strong>{{ $book->title }}</strong>" has been issued to you by the library admin.</p>

<p>Issued at: {{ now() }}</p>

<p>If you have any questions, reply to this email.</p>

<p>Regards,<br>The Library Team</p>