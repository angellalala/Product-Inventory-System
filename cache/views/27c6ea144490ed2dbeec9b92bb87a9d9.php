

<?php $__env->startSection('content'); ?>

<div class="form-container">
    <h2>Add New Product</h2>

    <form method="POST" action="index.php?page=store">
        <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" placeholder="Enter product name" required>
        </div>

        <div class="form-group">
            <label for="category">Category *</label>
            <input type="text" id="category" name="category" placeholder="Enter category" required>
        </div>

        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" placeholder="0.00" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" id="quantity" name="quantity" placeholder="0" min="0" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Enter product description (optional)"></textarea>
        </div>

        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Save Product</button>
        </div>

    </form>
</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\producinventorysystemfullstack\app\views/products/create.blade.php ENDPATH**/ ?>