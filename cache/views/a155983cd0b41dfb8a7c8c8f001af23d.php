<?php if($results->num_rows > 0): ?>
    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($p['name']); ?></td>
            <td><?php echo e($p['category']); ?></td>
            <td><?php echo e($p['price']); ?></td>
            <td><?php echo e($p['quantity']); ?></td>
            <td><?php echo e($p['description']); ?></td>
            <td>
                <a href="index.php?page=edit&id=<?php echo e($p['id']); ?>" class="btn btn-warning">Edit</a>
                <form action="index.php?page=delete" method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this product?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <tr>
        <td colspan="6">No results found</td>
    </tr>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\producinventorysystemfullstack\app\views/products/search_results.blade.php ENDPATH**/ ?>