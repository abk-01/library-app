<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- App styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/books.css')); ?>">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('books.index')); ?>">Library</a>

        <div class="navbar-nav">
            <a class="nav-link" href="<?php echo e(route('books.index')); ?>">Books</a>
            
        </div>
        <div class="ms-auto">
            <button id="dark-toggle" class="btn btn-sm btn-dark btn-dark-toggle" title="Toggle dark mood">🌙</button>
        </div>
    </div>
</nav>

<div class="container">

    <?php if(session('success')): ?>
        <div class="alert alert-success mt-2">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (function(){
        const toggle = document.getElementById('dark-toggle');
        if(!toggle) return;
        const apply = (isDark) => {
            if(isDark) document.documentElement.classList.add('dark-mode');
            else document.documentElement.classList.remove('dark-mode');
            toggle.textContent = isDark ? '☀️' : '🌙';
        };
        // initialize from localStorage
        const pref = localStorage.getItem('library_dark_mode');
        apply(pref === '1');
        toggle.addEventListener('click', function(){
            const now = document.documentElement.classList.toggle('dark-mode');
            localStorage.setItem('library_dark_mode', now ? '1' : '0');
            toggle.textContent = now ? '☀️' : '🌙';
        });
    })();
</script>

<!-- Category details modal (Bootstrap) -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="categoryModalDesc" class="mb-0"></p>
            </div>
        </div>
    </div>
</div>

<script>
        (function(){
                // Delegate clicks on view-details anchors to open the modal
                document.addEventListener('click', function(e){
                        const target = e.target.closest('.view-details');
                        if(!target) return;
                        e.preventDefault();
                        const name = target.getAttribute('data-cat-name') || 'Category';
                        const desc = target.getAttribute('data-cat-desc') || 'No description available.';
                        const titleEl = document.getElementById('categoryModalLabel');
                        const descEl = document.getElementById('categoryModalDesc');
                        if(titleEl) titleEl.textContent = name;
                        if(descEl) descEl.textContent = desc;
                        const modalEl = document.getElementById('categoryModal');
                        if(modalEl){
                                const modal = new bootstrap.Modal(modalEl);
                                modal.show();
                        }
                });
        })();
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\library-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>