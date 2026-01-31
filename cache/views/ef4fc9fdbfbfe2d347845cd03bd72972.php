<?php $__env->startSection('content'); ?>

<div class="container">

    <div class="top-bar">
        <a href="index.php?page=create" class="btn btn-primary">
            Add Product
        </a>

        <div class="search-box">
            <input type="text" id="search" placeholder="Search products..." />
        </div>
    </div>


    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="searchResults">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($p['name']); ?></td>
                    <td><?php echo e($p['category']); ?></td>
                    <td><?php echo e($p['price']); ?></td>
                    <td><?php echo e($p['quantity']); ?></td>
                    <td><?php echo e($p['description']); ?></td>
                    <td class="table-actions">
                        <a href="index.php?page=edit&id=<?php echo e($p['id']); ?>" class="btn btn-warning">Edit</a>

                        <form action="index.php?page=delete" method="POST">
                            <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Delete this product?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\producinventorysystemfullstack\app\views/products/index.blade.php ENDPATH**/ ?>