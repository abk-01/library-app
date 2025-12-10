@extends('layouts.app')

@section('content')
<div class="edit-page">
    <h1>Edit Book</h1>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="edit-grid">
        <div class="edit-form">
            <form id="book-edit-form" method="POST" action="{{ route('books.update', $book->id) }}">
                @csrf
                @method('PUT')

                <label>Title:</label>
                <input id="field-title" type="text" name="title" value="{{ $book->title }}" required>

                <label>Author:</label>
                <input id="field-author" type="text" name="author" value="{{ $book->author }}" required>

                <label>Category:</label>
                <select id="field-category" name="book_cate_id" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $book->book_cate_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex-row">
                    <div>
                        <label>Price:</label>
                        <input type="number" step="0.01" name="price" value="{{ $book->price }}" required>
                    </div>
                    <div>
                        <label>Stock:</label>
                        <div class="stock-control">
                            <button type="button" id="stock-dec" class="btn-small">-</button>
                            <input id="field-stock" type="number" name="stock" value="{{ $book->stock }}" required>
                            <button type="button" id="stock-inc" class="btn-small">+</button>
                        </div>
                    </div>
                </div>

                <div style="margin-top:12px;display:flex;gap:8px;align-items:center;">
                    <button type="submit" class="btn-add">Save changes</button>
                    <a href="{{ route('books.index') }}" style="margin-left:8px;">Back</a>
                </div>
            </form>
        </div>

        <div class="edit-preview">
            <div class="preview-card">
                <div class="preview-header">Cover Preview</div>
                <div class="preview-body">
                    @php
                        $coverPath = 'covers/book_' . $book->id . '.png';
                        $svgPath = 'covers/book_' . $book->id . '.svg';
                    @endphp
                    <img id="coverPreview" class="cover-large" src="{{ Storage::disk('public')->exists($coverPath) ? asset('storage/' . $coverPath) : (Storage::disk('public')->exists($svgPath) ? asset('storage/' . $svgPath) : $book->coverSvg(240,320)) }}" alt="Cover">
                </div>
                <div class="preview-meta">ID: {{ $book->id }} &nbsp; | &nbsp; Title: {{ $book->title }}</div>
            </div>
        </div>
    </div>
</div>

<script>
    (function(){
        const token = '{{ csrf_token() }}';
        const bookId = '{{ $book->id }}';
        const cover = document.getElementById('coverPreview');
        const titleField = document.getElementById('field-title');
        const authorField = document.getElementById('field-author');
        const categoryField = document.getElementById('field-category');
        const stockField = document.getElementById('field-stock');
        const incBtn = document.getElementById('stock-inc');
        const decBtn = document.getElementById('stock-dec');

        function setLoading(el, on){
            el.style.opacity = on ? '0.5' : '1';
        }

        // live preview and regenerate buttons were removed per request

    // quick stock adjust
        incBtn.addEventListener('click', function(){ adjustStock(1); });
        decBtn.addEventListener('click', function(){ adjustStock(-1); });

        function adjustStock(delta){
            fetch('/books/' + bookId + '/adjust-stock', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ delta: delta })
            }).then(r => r.json()).then(json => {
                if(json.stock !== undefined){
                    stockField.value = json.stock;
                    if(json.out_of_stock) {
                        showInlineNotice('This book is now out of stock.');
                    }
                }
            }).catch(console.error);
        }

        function showInlineNotice(msg){
            let el = document.getElementById('inline-notice');
            if(!el){
                el = document.createElement('div');
                el.id = 'inline-notice';
                el.style.margin = '10px 0';
                el.style.padding = '10px';
                el.style.background = '#fdecea';
                el.style.color = '#6b0b0b';
                el.style.borderRadius = '6px';
                document.querySelector('.edit-page').insertBefore(el, document.querySelector('.edit-page').firstChild);
            }
            el.textContent = msg;
        }
    })();
</script>

@endsection
