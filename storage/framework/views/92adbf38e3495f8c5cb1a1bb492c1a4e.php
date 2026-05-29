

<?php $__env->startSection('title', 'Analytics'); ?>
<?php $__env->startSection('page-title', 'Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="glass-card stat-card warning p-4 text-center">
            <h3 class="text-white"><?php echo e($bookingsByStatus['pending']); ?></h3>
            <p class="text-light mb-0">Pending Bookings</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card stat-card success p-4 text-center">
            <h3 class="text-white"><?php echo e($bookingsByStatus['approved']); ?></h3>
            <p class="text-light mb-0">Approved Bookings</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card stat-card danger p-4 text-center">
            <h3 class="text-white"><?php echo e($bookingsByStatus['rejected']); ?></h3>
            <p class="text-light mb-0">Rejected Bookings</p>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3">Cars by Category</h5>
            <?php $__currentLoopData = $categoryStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex justify-content-between text-light mb-2">
                <span><?php echo e($cat); ?></span>
                <strong><?php echo e($count); ?></strong>
            </div>
            <div class="progress mb-3" style="height: 6px;">
                <div class="progress-bar bg-primary" style="width: <?php echo e(($count / max(array_values($categoryStats))) * 100); ?>%"></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3">Cars by City</h5>
            <?php $__currentLoopData = $cityStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex justify-content-between text-light mb-2">
                <span><?php echo e($city); ?></span>
                <strong><?php echo e($count); ?></strong>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/admin/analytics.blade.php ENDPATH**/ ?>