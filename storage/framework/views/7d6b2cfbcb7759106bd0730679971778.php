

<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card primary">
            <div class="stat-value"><?php echo e($stats['total_users']); ?></div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card info">
            <div class="stat-value"><?php echo e($stats['total_cars']); ?></div>
            <div class="stat-label">Total Cars</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card success">
            <div class="stat-value"><?php echo e($stats['total_bookings']); ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card warning">
            <div class="stat-value"><?php echo e($stats['pending']); ?></div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card success">
            <div class="stat-value"><?php echo e($stats['approved']); ?></div>
            <div class="stat-label">Approved</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="glass-card stat-card danger">
            <div class="stat-value"><?php echo e($stats['rejected']); ?></div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="glass-card stat-card p-4">
            <h5 class="text-white">Availability Analytics</h5>
            <p class="mb-1 text-light">Available: <strong class="text-success"><?php echo e($availableCars); ?></strong></p>
            <p class="mb-0 text-light">Booked: <strong class="text-warning"><?php echo e($bookedCars); ?></strong></p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="glass-card stat-card p-4">
            <h5 class="text-white">Quick Actions</h5>
            <a href="<?php echo e(route('admin.cars.create')); ?>" class="btn btn-primary btn-sm me-2">Add Car</a>
            <a href="<?php echo e(route('admin.bookings')); ?>" class="btn btn-warning btn-sm me-2">View Requests</a>
            <a href="<?php echo e(route('admin.analytics')); ?>" class="btn btn-outline-light btn-sm">Analytics</a>
        </div>
    </div>
</div>

<div class="glass-card p-4">
    <h5 class="text-white mb-3">Recent Bookings</h5>
    <div class="table-responsive admin-table">
        <table class="table table-dark mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Pickup</th>
                    <th>Return</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($booking->customer_name); ?></td>
                    <td><?php echo e($booking->car_name); ?></td>
                    <td><?php echo e($booking->pickup_date); ?></td>
                    <td><?php echo e($booking->return_date); ?></td>
                    <td><span class="badge status-badge-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('admin.bookings.view', $booking->_id)); ?>" class="btn btn-sm btn-outline-light">View</a>
                        <?php if($booking->status === 'pending'): ?>
                        <form action="<?php echo e(route('admin.bookings.approve', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-success">Approve</button></form>
                        <form action="<?php echo e(route('admin.bookings.reject', $booking->_id)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-danger">Reject</button></form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>