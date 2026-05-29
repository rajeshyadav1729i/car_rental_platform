

<?php $__env->startSection('title', 'Manage Cars'); ?>
<?php $__env->startSection('page-title', 'Manage Cars'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('admin.cars.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Car</a>
</div>
<div class="glass-card p-4">
    <div class="table-responsive admin-table">
        <table class="table table-dark mb-0">
            <thead>
                <tr>
                    <th>Car</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Price/Day</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <img src="<?php echo e($car->image_url); ?>" width="60" height="40" class="rounded me-2" alt="" style="object-fit:cover" onerror="this.onerror=null;this.src='<?php echo e($car->fallback_image_url); ?>';">
                        <?php echo e($car->brand); ?> <?php echo e($car->model); ?>

                    </td>
                    <td><?php echo e($car->category); ?></td>
                    <td><?php echo e($car->location); ?></td>
                    <td class="text-success">₹<?php echo e(number_format($car->price_per_day)); ?>/day</td>
                    <td><span class="badge <?php echo e($car->availability === 'available' ? 'bg-success' : 'bg-secondary'); ?>"><?php echo e(ucfirst($car->availability)); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('admin.cars.edit', $car->_id)); ?>" class="btn btn-sm btn-outline-light">Edit</a>
                        <form action="<?php echo e(route('admin.cars.destroy', $car->_id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this car?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/admin/cars/index.blade.php ENDPATH**/ ?>