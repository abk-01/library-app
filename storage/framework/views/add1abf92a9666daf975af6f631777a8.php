

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>📚 Library Books</h1>

        <a href="<?php echo e(route('books.create')); ?>" class="btn-add">
            ➕ Add New Book
        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="btn-dashboard" style="margin-left:10px;">
            🧑‍💻 User Dashboard
        </a>
    </div>

    <?php
        // show success from session or from query param fallback
        $successMessage = session('success') ?? request('success');
    ?>

    <?php if($successMessage): ?>
        <div class="alert-success">
            <?php echo e($successMessage); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert-error">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>
    
    <?php
        $warningMessage = session('warning') ?? request('warning');
    ?>
    <?php if($warningMessage): ?>
        <div class="alert-error" style="background:#fff4e5;color:#7a4b00;">
            <?php echo e($warningMessage); ?>

        </div>
    <?php endif; ?>

    
    <?php if(!empty($outOfStock) && $outOfStock->isNotEmpty()): ?>
        <div class="alert-error" style="background:#fdecea;color:#6b0b0b;">
            <strong><?php echo e($outOfStock->count()); ?> book(s) out of stock:</strong>
            <?php $__currentLoopData = $outOfStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('books.edit', $o->id)); ?>" style="color:#6b0b0b;margin-left:8px;text-decoration:underline;"><?php echo e($o->title); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="filter-bar">
        <form method="GET" action="<?php echo e(route('books.index')); ?>">
            <label>Search: </label>
            <input type="text" name="q" placeholder="title or author" value="<?php echo e(request('q')); ?>">

            <label style="margin-left:10px">Filter by Category: </label>
            <select name="category_id" onchange="this.form.submit()">
                <option value="">All</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>"
                        <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button type="submit">Search</button>
        </form>
    </div>

    <?php if($books->isEmpty()): ?>
        <div class="empty-message">
            No books found. <br>
            <a href="<?php echo e(route('books.create')); ?>">Click here to add a book.</a>
        </div>
    <?php else: ?>
        <div class="book-container">
            <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="book-card card-hero">

                    <div class="card-body">
                        <div class="cover-wrap">
                            <?php
                                $coverPath = 'covers/book_' . $book->id . '.svg';
                                $pngPath = 'covers/book_' . $book->id . '.png';
                            ?>
                            <?php if(\Illuminate\Support\Facades\Storage::disk('public')->exists($pngPath)): ?>
                                <img class="cover-large" src="<?php echo e(asset('storage/' . $pngPath)); ?>" alt="Cover">
                            <?php elseif(\Illuminate\Support\Facades\Storage::disk('public')->exists($coverPath)): ?>
                                <img class="cover-large" src="<?php echo e(asset('storage/' . $coverPath)); ?>" alt="Cover">
                            <?php else: ?>
                                <img class="cover-large" src="<?php echo e($book->coverSvg(160,240)); ?>" alt="Cover">
                            <?php endif; ?>
                        </div>

                        <div class="card-info">
                            <div class="info-top">
                                <div class="author-block">
                                    <img class="author-avatar" src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($book->author ?: 'Unknown')); ?>&background=333344&color=fff&size=64" alt="Author">
                                    <div class="author-meta">
                                        <div class="author-name"><?php echo e($book->author); ?></div>
                                        <div class="author-sub"><?php echo e($book->category?->name ?? 'No Category'); ?></div>
                                    </div>
                                </div>

                                <div class="stats-block">
                                    <div class="stat">
                                        <div class="stat-label">Current Available</div>
                                        <div class="stat-value"><?php echo e($book->stock > 0 ? $book->stock : 0); ?></div>
                                    </div>
                                    <div class="stat">
                                        <div class="stat-label">Total</div>
                                        <div class="stat-value"><?php echo e($book->total ?? ($book->stock)); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-bottom">
                                <div class="book-title"><?php echo e($book->title); ?></div>
                                <a href="#" class="view-details" data-cat-name="<?php echo e(e($book->category?->name ?? 'No Category')); ?>" data-cat-desc="<?php echo e(e($book->category?->description ?? 'No description available.')); ?>">View Item Details</a>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a class="btn-edit" href="<?php echo e(route('books.edit', $book->id)); ?>">Edit</a>

                        <form action="<?php echo e(route('books.destroy', $book->id)); ?>" method="POST" onsubmit="return confirm('Delete this book?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>

                        <a class="btn-borrow" href="<?php echo e(route('borrow.create', $book->id)); ?>">Issue</a>
                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="pagination" style="margin-top:20px">
            <?php echo e($books->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\library-app\resources\views/books/index.blade.php ENDPATH**/ ?>