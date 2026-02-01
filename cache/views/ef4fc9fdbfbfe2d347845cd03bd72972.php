<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1>Product Inventory System</h1>
    <p>Manage your products efficiently</p>
</div>

<div class="content-wrapper">
    
    <div class="search-action-bar">
        <div class="search-container">
            <div class="search-wrapper">
                <input type="text" id="search" placeholder="Search products..." />
            </div>
        </div>
        <a href="index.php?page=create" class="btn btn-add">Add Product</a>
    </div>

    <div class="products-container">
        <div class="products-header">
            <div>NAME</div>
            <div>CATEGORY</div>
            <div>PRICE</div>
            <div>QUANTITY</div>
            <div>DESCRIPTION</div>
            <div>ACTION</div>
        </div>

        <div id="searchResults">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-row">
                    <div class="product-name"><?php echo e($p['name']); ?></div>
                    <div class="product-category"><?php echo e($p['category']); ?></div>
                    <div class="product-price"><?php echo e($p['price']); ?></div>
                    <div class="product-quantity"><?php echo e($p['quantity']); ?></div>
                    <div class="product-description"><?php echo e($p['description']); ?></div>
                    <div class="product-actions">
                        <a href="index.php?page=edit&id=<?php echo e($p['id']); ?>" class="btn btn-edit">Edit</a>
                        <form action="index.php?page=delete" method="POST" style="display:inline;">
                            <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
                            <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                            <button type="submit" class="btn btn-delete"
                                onclick="return confirm('Delete this product?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\producinventorysystemfullstack\app\views/products/index.blade.php ENDPATH**/ ?>