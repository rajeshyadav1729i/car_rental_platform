<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> - DriveIndia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/admin.css')); ?>" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar glass-panel">
            <div class="sidebar-brand p-3">
                <h5 class="text-white mb-0"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</h5>
            </div>
            <nav class="nav flex-column p-3">
                <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="bi bi-grid me-2"></i>Dashboard
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.cars*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.cars')); ?>">
                    <i class="bi bi-car-front me-2"></i>Manage Cars
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.bookings*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.bookings')); ?>">
                    <i class="bi bi-calendar-check me-2"></i>Booking Requests
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.users') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users')); ?>">
                    <i class="bi bi-people me-2"></i>Manage Users
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.analytics') ? 'active' : ''); ?>" href="<?php echo e(route('admin.analytics')); ?>">
                    <i class="bi bi-bar-chart me-2"></i>Analytics
                </a>
                <hr class="border-light opacity-25">
                <a class="nav-link" href="<?php echo e(route('home')); ?>"><i class="bi bi-house me-2"></i>View Site</a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="nav-link btn btn-link text-start w-100 text-danger border-0">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            </nav>
        </aside>
        <main class="admin-main">
            <div class="admin-topbar glass-panel mb-4 p-3">
                <h4 class="mb-0 text-white"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h4>
            </div>
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/layouts/admin.blade.php ENDPATH**/ ?>