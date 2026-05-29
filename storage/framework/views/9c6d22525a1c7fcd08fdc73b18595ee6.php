

<?php $__env->startSection('title', 'Booking History'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="section-title">Booking History</h1>
    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th>Car</th>
                        <th>Pickup</th>
                        <th>Return</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($booking->car_name); ?></td>
                        <td><?php echo e($booking->pickup_date); ?></td>
                        <td><?php echo e($booking->return_date); ?></td>
                        <td class="text-success"><?php echo e($booking->total_amount); ?></td>
                        <td>
                            <span class="badge status-badge-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-light">No bookings yet. <a href="<?php echo e(route('cars.index')); ?>">Browse cars</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/bookings/history.blade.php ENDPATH**/ ?>