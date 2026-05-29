

<?php $__env->startSection('title', 'Booking Requests'); ?>
<?php $__env->startSection('page-title', 'Booking Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="glass-card p-4">
    <div class="table-responsive admin-table">
        <table class="table table-dark mb-0">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Car Name</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($booking->customer_name); ?></td>
                    <td><?php echo e($booking->car_name); ?></td>
                    <td><?php echo e($booking->pickup_date); ?></td>
                    <td><?php echo e($booking->return_date); ?></td>
                    <td class="text-success"><?php echo e($booking->total_amount); ?></td>
                    <td><span class="badge status-badge-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('admin.bookings.view', $booking->_id)); ?>" class="btn btn-sm btn-outline-light">View</a>
                        <?php if($booking->status === 'pending'): ?>
                        <form action="<?php echo e(route('admin.bookings.approve', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-success">Approve</button></form>
                        <form action="<?php echo e(route('admin.bookings.reject', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-danger">Reject</button></form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center">No bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/admin/bookings.blade.php ENDPATH**/ ?>