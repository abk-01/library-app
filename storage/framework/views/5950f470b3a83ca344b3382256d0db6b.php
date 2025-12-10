

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>User Dashboard</h1>
        <a href="<?php echo e(route('books.index')); ?>">Admin Books</a>
    </div>

    <?php
        $successMessage = session('success') ?? request('success');
        $errorMessage = session('error') ?? request('error');
    ?>

    <?php if($successMessage): ?>
        <div class="alert-success"><?php echo e($successMessage); ?></div>
    <?php endif; ?>

    <?php if($errorMessage): ?>
        <div class="alert-error"><?php echo e($errorMessage); ?></div>
    <?php endif; ?>

    <form method="GET" action="<?php echo e(route('dashboard')); ?>">
        <input type="text" name="q" placeholder="Search title or author" value="<?php echo e(request('q')); ?>">
        <button type="submit">Search</button>
    </form>

    <?php if($books->isEmpty()): ?>
        <div>No books available.</div>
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
                        <form method="POST" action="<?php echo e(route('books.buy', $book->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-buy" <?php if($book->stock <= 0): ?> disabled <?php endif; ?>>Buy</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="pagination" style="margin-top:20px">
            <?php echo e($books->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\library-app\resources\views/dashboard.blade.php ENDPATH**/ ?>