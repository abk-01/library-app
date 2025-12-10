<h1>Return Book</h1>

<p><strong>Book:</strong> {{ $borrowRecord->book->title }}</p>
<p><strong>Issued to:</strong> {{ $borrowRecord->user->name }} ({{ $borrowRecord->user->email }})</p>
<p><strong>Issued at:</strong> {{ $borrowRecord->issued_at }}</p>

<form method="POST" action="{{ route('borrow.returnSubmit', $borrowRecord->id) }}">
    @csrf
    <button type="submit">Confirm Return</button>
</form>

<br>
<a href="{{ route('books.index') }}">Back</a>
