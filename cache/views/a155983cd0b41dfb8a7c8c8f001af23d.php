<?php if($results->num_rows > 0): ?>
    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this product?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <div class="product-row">
        <div style="grid-column: 1 / -1; text-align: center; color: #999; padding: 40px;">
            No results found
        </div>
    </div>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\producinventorysystemfullstack\app\views/products/search_results.blade.php ENDPATH**/ ?>