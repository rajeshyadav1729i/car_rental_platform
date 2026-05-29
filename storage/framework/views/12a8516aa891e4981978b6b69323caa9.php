

<?php $__env->startSection('title', $car->display_name); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-lg-7">
            <?php echo $__env->make('partials.car-image', ['car' => $car, 'class' => 'car-detail-img glass-card mb-4'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-lg-5">
            <div class="glass-card p-4">
                <span class="badge bg-primary mb-2"><?php echo e($car->category); ?></span>
                <h1 class="text-white"><?php echo e($car->brand); ?> <?php echo e($car->model); ?></h1>
                <p class="text-light"><i class="bi bi-geo-alt me-2"></i><?php echo e($car->location); ?></p>
                <h3 class="text-success"><?php echo e($car->formatted_price); ?></h3>
                <div class="rating-stars mb-3"><i class="bi bi-star-fill"></i> <?php echo e($car->rating); ?> / 5.0</div>
                <ul class="list-unstyled text-light">
                    <li class="mb-2"><i class="bi bi-fuel-pump me-2"></i><?php echo e($car->fuel_type); ?></li>
                    <li class="mb-2"><i class="bi bi-gear me-2"></i><?php echo e($car->transmission); ?></li>
                    <li class="mb-2"><i class="bi bi-people me-2"></i><?php echo e($car->seats); ?> Seats</li>
                    <li class="mb-2">
                        Availability:
                        <span class="badge <?php echo e($car->availability === 'available' ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e(ucfirst($car->availability)); ?>

                        </span>
                    </li>
                </ul>
                <p class="text-light opacity-75"><?php echo e($car->description); ?></p>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isCustomer() && $car->isAvailable()): ?>
                    <hr class="border-light opacity-25">
                    <h5 class="text-white">Book This Car</h5>
                    <form method="POST" action="<?php echo e(route('bookings.store', $car->_id)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label text-light">Pickup Date</label>
                            <input type="date" name="pickup_date" class="form-control <?php $__errorArgs = ['pickup_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   min="<?php echo e(date('Y-m-d')); ?>" value="<?php echo e(old('pickup_date')); ?>" required>
                            <?php $__errorArgs = ['pickup_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Return Date</label>
                            <input type="date" name="return_date" class="form-control <?php $__errorArgs = ['return_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" value="<?php echo e(old('return_date')); ?>" required>
                            <?php $__errorArgs = ['return_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <p class="small text-light opacity-75">Estimated: ₹<?php echo e(number_format($car->price_per_day)); ?>/day × rental days</p>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-plus me-2"></i>Request Booking
                        </button>
                        <p class="small text-warning mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Booking will be pending until admin approval.</p>
                    </form>
                    <?php elseif(!$car->isAvailable()): ?>
                    <div class="alert alert-warning mt-3">This car is currently not available.</div>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mt-3">Login to Book</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3 class="section-title">Reviews</h3>
            <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->isCustomer()): ?>
            <div class="glass-card p-4 mb-4">
                <h5 class="text-white">Write a Review</h5>
                <form method="POST" action="<?php echo e(route('reviews.store', $car->_id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label text-light">Rating (1-5)</label>
                        <select name="rating" class="form-select" required>
                            <?php for($i=5;$i>=1;$i--): ?>
                            <option value="<?php echo e($i); ?>"><?php echo e($i); ?> Star<?php echo e($i>1?'s':''); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Comment</label>
                        <textarea name="comment" class="form-control" rows="3" required maxlength="500"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Submit Review</button>
                </form>
            </div>
            <?php endif; ?>
            <?php endif; ?>
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="glass-card p-3 mb-3">
                <div class="rating-stars">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <i class="bi bi-star<?php echo e($i <= $review->rating ? '-fill' : ''); ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-light mb-1"><?php echo e($review->comment); ?></p>
                <small class="text-light opacity-50">— <?php echo e($review->user_name); ?></small>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-light opacity-75">No reviews yet. Be the first!</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/cars/show.blade.php ENDPATH**/ ?>