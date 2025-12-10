<h1>Add New Book</h1>

<?php
    $errorMessage = session('error') ?? request('error');
    $successMessage = session('success') ?? request('success');
?>

<?php if($errorMessage): ?>
    <div style="color:red;"><?php echo e($errorMessage); ?></div>
<?php endif; ?>

<?php if($successMessage): ?>
    <div style="color:green;"><?php echo e($successMessage); ?></div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <ul style="color:red;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('books.store')); ?>">
    <?php echo csrf_field(); ?>

    <label>Title:</label>
    <input type="text" name="title" value="<?php echo e(old('title')); ?>" required><br><br>

    <label>Author:</label>
    <input type="text" name="author" value="<?php echo e(old('author')); ?>" required><br><br>

    <label>Category:</label>
    <select name="book_cate_id" required>
        <option value="">Select</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>" <?php echo e(old('book_cate_id') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select><br><br>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="<?php echo e(old('price')); ?>" required><br><br>

    <label>Stock:</label>
    <input type="number" name="stock" value="<?php echo e(old('stock')); ?>" required><br><br>

    <button type="submit">Save</button>
</form>

<br>
<a href="<?php echo e(route('books.index')); ?>">Back</a>
<?php /**PATH C:\laragon\www\library-app\resources\views/books/create.blade.php ENDPATH**/ ?>