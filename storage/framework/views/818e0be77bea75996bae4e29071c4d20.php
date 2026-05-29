

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="section-title">Welcome, <?php echo e(auth()->user()->name); ?>!</h1>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass-card dashboard-stat">
                <h3><?php echo e($totalBookings); ?></h3>
                <p class="text-light mb-0">Total Bookings</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card dashboard-stat">
                <h3><?php echo e($pendingBookings->count()); ?></h3>
                <p class="text-light mb-0">Pending Requests</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card dashboard-stat">
                <h3><?php echo e($approvedBookings->count()); ?></h3>
                <p class="text-light mb-0">Approved Rentals</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="glass-card p-4">
                <h4 class="text-white mb-3"><i class="bi bi-hourglass-split me-2 text-warning"></i>Pending Bookings</h4>
                <?php $__empty_1 = true; $__currentLoopData = $pendingBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="border-bottom border-light border-opacity-10 py-3">
                    <strong class="text-white"><?php echo e($booking->car_name); ?></strong>
                    <p class="text-light small mb-1"><?php echo e($booking->pickup_date); ?> → <?php echo e($booking->return_date); ?></p>
                    <span class="badge status-badge-pending"><?php echo e(ucfirst($booking->status)); ?></span>
                    <span class="text-success ms-2"><?php echo e($booking->total_amount); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-light opacity-75">No pending bookings.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="glass-card p-4">
                <h4 class="text-white mb-3"><i class="bi bi-check-circle me-2 text-success"></i>Booked Cars</h4>
                <?php $__empty_1 = true; $__currentLoopData = $approvedBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="border-bottom border-light border-opacity-10 py-3">
                    <strong class="text-white"><?php echo e($booking->car_name); ?></strong>
                    <p class="text-light small mb-1"><?php echo e($booking->pickup_date); ?> → <?php echo e($booking->return_date); ?></p>
                    <span class="badge status-badge-approved"><?php echo e(ucfirst($booking->status)); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-light opacity-75">No approved bookings yet.</p>
                <?php endif; ?>
                <a href="<?php echo e(route('bookings.history')); ?>" class="btn btn-outline-light btn-sm mt-3">View Full History</a>
            </div>
        </div>
    </div>
    <a href="<?php echo e(route('cars.index')); ?>" class="btn btn-primary"><i class="bi bi-car-front me-2"></i>Browse More Cars</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/dashboard.blade.php ENDPATH**/ ?>