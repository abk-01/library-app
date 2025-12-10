@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>📚 Library Books</h1>

        <a href="{{ route('books.create') }}" class="btn-add">
            ➕ Add New Book
        </a>
        <a href="{{ route('dashboard') }}" class="btn-dashboard" style="margin-left:10px;">
            🧑‍💻 User Dashboard
        </a>
    </div>

    @php
        // show success from session or from query param fallback
        $successMessage = session('success') ?? request('success');
    @endphp

    @if($successMessage)
        <div class="alert-success">
            {{ $successMessage }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif
    
    @php
        $warningMessage = session('warning') ?? request('warning');
    @endphp
    @if($warningMessage)
        <div class="alert-error" style="background:#fff4e5;color:#7a4b00;">
            {{ $warningMessage }}
        </div>
    @endif

    {{-- Admin summary for out-of-stock books --}}
    @if(!empty($outOfStock) && $outOfStock->isNotEmpty())
        <div class="alert-error" style="background:#fdecea;color:#6b0b0b;">
            <strong>{{ $outOfStock->count() }} book(s) out of stock:</strong>
            @foreach($outOfStock as $o)
                <a href="{{ route('books.edit', $o->id) }}" style="color:#6b0b0b;margin-left:8px;text-decoration:underline;">{{ $o->title }}</a>
            @endforeach
        </div>
    @endif

    <div class="filter-bar">
        <form method="GET" action="{{ route('books.index') }}">
            <label>Search: </label>
            <input type="text" name="q" placeholder="title or author" value="{{ request('q') }}">

            <label style="margin-left:10px">Filter by Category: </label>
            <select name="category_id" onchange="this.form.submit()">
                <option value="">All</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Search</button>
        </form>
    </div>

    @if($books->isEmpty())
        <div class="empty-message">
            No books found. <br>
            <a href="{{ route('books.create') }}">Click here to add a book.</a>
        </div>
    @else
        <div class="book-container">
            @foreach ($books as $book)
                <div class="book-card card-hero">

                    <div class="card-body">
                        <div class="cover-wrap">
                            @php
                                $coverPath = 'covers/book_' . $book->id . '.svg';
                                $pngPath = 'covers/book_' . $book->id . '.png';
                            @endphp
                            @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($pngPath))
                                <img class="cover-large" src="{{ asset('storage/' . $pngPath) }}" alt="Cover">
                            @elseif(\Illuminate\Support\Facades\Storage::disk('public')->exists($coverPath))
                                <img class="cover-large" src="{{ asset('storage/' . $coverPath) }}" alt="Cover">
                            @else
                                <img class="cover-large" src="{{ $book->coverSvg(160,240) }}" alt="Cover">
                            @endif
                        </div>

                        <div class="card-info">
                            <div class="info-top">
                                <div class="author-block">
                                    <img class="author-avatar" src="https://ui-avatars.com/api/?name={{ urlencode($book->author ?: 'Unknown') }}&background=333344&color=fff&size=64" alt="Author">
                                    <div class="author-meta">
                                        <div class="author-name">{{ $book->author }}</div>
                                        <div class="author-sub">{{ $book->category?->name ?? 'No Category' }}</div>
                                    </div>
                                </div>

                                <div class="stats-block">
                                    <div class="stat">
                                        <div class="stat-label">Current Available</div>
                                        <div class="stat-value">{{ $book->stock > 0 ? $book->stock : 0 }}</div>
                                    </div>
                                    <div class="stat">
                                        <div class="stat-label">Total</div>
                                        <div class="stat-value">{{ $book->total ?? ($book->stock) }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-bottom">
                                <div class="book-title">{{ $book->title }}</div>
                                <a href="#" class="view-details" data-cat-name="{{ e($book->category?->name ?? 'No Category') }}" data-cat-desc="{{ e($book->category?->description ?? 'No description available.') }}">View Item Details</a>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a class="btn-edit" href="{{ route('books.edit', $book->id) }}">Edit</a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>

                        <a class="btn-borrow" href="{{ route('borrow.create', $book->id) }}">Issue</a>
                    </div>

                </div>
            @endforeach
        </div>
        <div class="pagination" style="margin-top:20px">
            {{ $books->appends(request()->query())->links() }}
        </div>
    @endif

@endsection
