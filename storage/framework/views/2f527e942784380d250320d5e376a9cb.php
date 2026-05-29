<div class="col-md-6 col-lg-4 mb-4">
    <div class="glass-card car-card h-100">
        <?php echo $__env->make('partials.car-image', ['car' => $car, 'class' => 'card-img-top'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h5 class="text-white mb-0"><?php echo e($car->brand); ?></h5>
                    <p class="text-light opacity-75 mb-0"><?php echo e($car->model); ?></p>
                </div>
                <span class="badge badge-price rounded-pill"><?php echo e($car->formatted_price); ?></span>
            </div>
            <p class="small mb-2">
                <i class="bi bi-geo-alt me-1"></i><?php echo e($car->location); ?>

                <span class="badge ms-2 <?php echo e($car->availability === 'available' ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e(ucfirst($car->availability)); ?>

                </span>
            </p>
            <div class="row small text-light opacity-75 mb-3">
                <div class="col-6"><i class="bi bi-fuel-pump me-1"></i><?php echo e($car->fuel_type); ?></div>
                <div class="col-6"><i class="bi bi-gear me-1"></i><?php echo e($car->transmission); ?></div>
                <div class="col-6"><i class="bi bi-people me-1"></i><?php echo e($car->seats); ?> seats</div>
                <div class="col-6 rating-stars">
                    <i class="bi bi-star-fill"></i> <?php echo e($car->rating); ?>

                </div>
            </div>
            <span class="badge bg-primary mb-2"><?php echo e($car->category); ?></span>
            <?php if(!empty($filters['rental_days'])): ?>
            <p class="small text-success mb-2">Est. <?php echo e($filters['rental_days']); ?> days: ₹<?php echo e(number_format($car->price_per_day * (int)$filters['rental_days'])); ?></p>
            <?php endif; ?>
            <a href="<?php echo e(route('cars.show', $car->_id)); ?><?php echo e(!empty($filters['rental_days']) ? '?days='.$filters['rental_days'] : ''); ?>" class="btn btn-primary w-100">View Details</a>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/partials/car-card.blade.php ENDPATH**/ ?>