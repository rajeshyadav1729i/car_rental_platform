<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'DriveIndia Rentals'); ?> - Car Rental India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">
                <i class="bi bi-car-front-fill me-2"></i>DriveIndia
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('cars.index')); ?>">Browse Cars</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">Admin Panel</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('bookings.history')); ?>">My Bookings</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('profile')); ?>">Profile</a></li>
                        <li class="nav-item">
                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm ms-2" href="<?php echo e(route('register')); ?>">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php if(session('success')): ?>
            <div class="container mt-5 pt-4">
                <div class="alert alert-success alert-dismissible fade show glass-alert" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="container mt-5 pt-4">
                <div class="alert alert-danger alert-dismissible fade show glass-alert" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer-glass mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white"><i class="bi bi-car-front-fill me-2"></i>DriveIndia Rentals</h5>
                    <p class="text-light opacity-75">India's premium car rental platform. Real-time availability across 12 major cities.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="text-white">Cities</h6>
                    <p class="text-light opacity-75 small">Delhi, Mumbai, Bangalore, Hyderabad, Pune, Ahmedabad, Kolkata, Chennai, Jaipur, Surat, Lucknow, Chandigarh</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="text-white">Contact</h6>
                    <p class="text-light opacity-75 small mb-1"><i class="bi bi-envelope me-2"></i>support@driveindia.in</p>
                    <p class="text-light opacity-75 small"><i class="bi bi-telephone me-2"></i>1800-DRIVE-IN</p>
                </div>
            </div>
            <hr class="border-light opacity-25">
            <p class="text-center text-light opacity-50 small mb-0">&copy; <?php echo e(date('Y')); ?> DriveIndia Rentals. All prices in INR (₹).</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/layouts/app.blade.php ENDPATH**/ ?>