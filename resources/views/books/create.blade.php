<h1>Add New Book</h1>

@php
    $errorMessage = session('error') ?? request('error');
    $successMessage = session('success') ?? request('success');
@endphp

@if($errorMessage)
    <div style="color:red;">{{ $errorMessage }}</div>
@endif

@if($successMessage)
    <div style="color:green;">{{ $successMessage }}</div>
@endif

@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('books.store') }}">
    @csrf

    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title') }}" required><br><br>

    <label>Author:</label>
    <input type="text" name="author" value="{{ old('author') }}" required><br><br>

    <label>Category:</label>
    <select name="book_cate_id" required>
        <option value="">Select</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('book_cate_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select><br><br>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="{{ old('price') }}" required><br><br>

    <label>Stock:</label>
    <input type="number" name="stock" value="{{ old('stock') }}" required><br><br>

    <button type="submit">Save</button>
</form>

<br>
<a href="{{ route('books.index') }}">Back</a>
