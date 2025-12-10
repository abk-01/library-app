<h1>Issue Book</h1>

<p><strong>Book:</strong> {{ $book->title }} (Stock: {{ $book->stock }})</p>

@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('borrow.store', $book->id) }}">
    @csrf

    <label>Select Member (User):</label>
    <select name="user_id" required>
        <option value="">Select</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
    </select><br><br>

    <p>Or enter new member details (optional):</p>
    <label>Name:</label>
    <input type="text" name="name" placeholder="Member name"><br><br>
    <label>Email:</label>
    <input type="email" name="email" placeholder="member@example.com"><br><br>

    <button type="submit">Issue Book</button>
</form>

<br>
<a href="{{ route('books.index') }}">Back</a>
