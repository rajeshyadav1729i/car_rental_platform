

<?php $__env->startSection('title', 'Booking Detail'); ?>
<?php $__env->startSection('page-title', 'Booking Detail'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <h5 class="text-white mb-4">Booking Information</h5>
            <table class="table table-dark">
                <tr><th>Customer</th><td><?php echo e($booking->customer_name); ?></td></tr>
                <tr><th>Car</th><td><?php echo e($booking->car_name); ?></td></tr>
                <tr><th>Pickup Date</th><td><?php echo e($booking->pickup_date); ?></td></tr>
                <tr><th>Return Date</th><td><?php echo e($booking->return_date); ?></td></tr>
                <tr><th>Rental Days</th><td><?php echo e($booking->rental_days ?? 'N/A'); ?></td></tr>
                <tr><th>Total Amount</th><td class="text-success"><?php echo e($booking->total_amount); ?></td></tr>
                <tr><th>Status</th><td><span class="badge status-badge-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td></tr>
            </table>
            <?php if($booking->status === 'pending'): ?>
            <div class="mt-3">
                <form action="<?php echo e(route('admin.bookings.approve', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-success">Approve Booking</button></form>
                <form action="<?php echo e(route('admin.bookings.reject', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-danger">Reject Booking</button></form>
            </div>
            <?php endif; ?>
            <a href="<?php echo e(route('admin.bookings')); ?>" class="btn btn-outline-light mt-3">Back to Bookings</a>
        </div>
    </div>
    <?php if($car): ?>
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <img src="<?php echo e($car->image); ?>" class="img-fluid rounded mb-3" alt="<?php echo e($car->display_name); ?>">
            <h5 class="text-white"><?php echo e($car->display_name); ?></h5>
            <p class="text-light small"><?php echo e($car->location); ?> | <?php echo e($car->formatted_price); ?></p>
            <span class="badge <?php echo e($car->availability === 'available' ? 'bg-success' : 'bg-secondary'); ?>"><?php echo e(ucfirst($car->availability)); ?></span>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/admin/booking-detail.blade.php ENDPATH**/ ?>