@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>User Dashboard</h1>
        <a href="{{ route('books.index') }}">Admin Books</a>
    </div>

    @php
        $successMessage = session('success') ?? request('success');
        $errorMessage = session('error') ?? request('error');
    @endphp

    @if($successMessage)
        <div class="alert-success">{{ $successMessage }}</div>
    @endif

    @if($errorMessage)
        <div class="alert-error">{{ $errorMessage }}</div>
    @endif

    <form method="GET" action="{{ route('dashboard') }}">
        <input type="text" name="q" placeholder="Search title or author" value="{{ request('q') }}">
        <button type="submit">Search</button>
    </form>

    @if($books->isEmpty())
        <div>No books available.</div>
    @else
        <div class="book-container">
            @foreach($books as $book)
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
                        <form method="POST" action="{{ route('books.buy', $book->id) }}">
                            @csrf
                            <button type="submit" class="btn-buy" @if($book->stock <= 0) disabled @endif>Buy</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination" style="margin-top:20px">
            {{ $books->appends(request()->query())->links() }}
        </div>
    @endif

@endsection