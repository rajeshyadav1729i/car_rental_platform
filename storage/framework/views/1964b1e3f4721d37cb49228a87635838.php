

<?php $__env->startSection('title', 'Browse Cars'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="section-title">Browse Cars in India</h1>
    <div class="row">
        <div class="col-lg-3">
            <div class="glass-card filter-sidebar">
                <h5 class="text-white mb-3"><i class="bi bi-funnel me-2"></i>Filters</h5>
                <form method="GET" action="<?php echo e(route('cars.index')); ?>">
                    <div class="mb-3">
                        <label class="form-label text-light small">Search</label>
                        <input type="text" name="search" class="form-control form-control-sm" value="<?php echo e($filters['search'] ?? ''); ?>" placeholder="Brand, model...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Location</label>
                        <select name="location" class="form-select form-select-sm">
                            <option value="">All Cities</option>
                            <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($city); ?>" <?php echo e(($filters['location'] ?? '') === $city ? 'selected' : ''); ?>><?php echo e($city); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat); ?>" <?php echo e(($filters['category'] ?? '') === $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Availability</label>
                        <select name="availability" class="form-select form-select-sm">
                            <option value="available" <?php echo e(($filters['availability'] ?? 'available') === 'available' ? 'selected' : ''); ?>>Available</option>
                            <option value="booked" <?php echo e(($filters['availability'] ?? '') === 'booked' ? 'selected' : ''); ?>>Booked</option>
                            <option value="">All</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Min Price (₹/day)</label>
                        <input type="number" name="min_price" class="form-control form-control-sm" value="<?php echo e($filters['min_price'] ?? ''); ?>" placeholder="e.g. 1000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Max Price (₹/day)</label>
                        <input type="number" name="max_price" class="form-control form-control-sm" value="<?php echo e($filters['max_price'] ?? ''); ?>" placeholder="e.g. 10000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light small">Rental Duration (days)</label>
                        <select name="rental_days" class="form-select form-select-sm">
                            <option value="">Any</option>
                            <?php $__currentLoopData = [1,2,3,5,7,14,30]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($d); ?>" <?php echo e(($filters['rental_days'] ?? '') == $d ? 'selected' : ''); ?>><?php echo e($d); ?> Day<?php echo e($d>1?'s':''); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Apply Filters</button>
                    <a href="<?php echo e(route('cars.index')); ?>" class="btn btn-outline-light btn-sm w-100 mt-2">Clear</a>
                </form>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php echo $__env->make('partials.car-card', ['car' => $car, 'filters' => $filters], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="glass-card p-5 text-center">
                            <i class="bi bi-car-front display-1 text-light opacity-50"></i>
                            <p class="text-light mt-3">No cars match your filters.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($cars->withQueryString()->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/cars/index.blade.php ENDPATH**/ ?>