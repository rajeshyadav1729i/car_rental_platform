

<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-section">
    <div class="container hero-content text-center text-white">
        <h1 class="display-4 fw-bold mb-3">Drive India with Confidence</h1>
        <p class="lead mb-4 opacity-90">Premium car rentals across 12 Indian cities. Real-time availability, instant booking requests, INR pricing only.</p>
        <a href="<?php echo e(route('cars.index')); ?>" class="btn btn-light btn-lg me-2"><i class="bi bi-search me-2"></i>Browse Cars</a>
        <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg">Get Started</a>
        <?php endif; ?>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center">Featured Cars</h2>
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $featuredCars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('partials.car-card', ['car' => $car, 'filters' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center"><p class="text-light">No cars available. Run <code>php artisan db:seed</code></p></div>
        <?php endif; ?>
    </div>
    <div class="text-center mt-4">
        <a href="<?php echo e(route('cars.index')); ?>" class="btn btn-primary">View All Cars</a>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center">Popular Categories</h2>
    <div class="row g-4">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?php echo e(route('cars.index', ['category' => $cat])); ?>" class="glass-card category-card">
                <i class="bi bi-car-front d-block mb-2"></i>
                <strong><?php echo e($cat); ?></strong>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center">How It Works</h2>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="glass-card step-card text-center">
                <div class="display-6 text-primary mb-3">1</div>
                <h5 class="text-white">Register</h5>
                <p class="text-light opacity-75 small">Create your account with Indian phone validation</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card step-card text-center">
                <div class="display-6 text-primary mb-3">2</div>
                <h5 class="text-white">Browse & Filter</h5>
                <p class="text-light opacity-75 small">Search by city, category, price in ₹</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card step-card text-center">
                <div class="display-6 text-primary mb-3">3</div>
                <h5 class="text-white">Book</h5>
                <p class="text-light opacity-75 small">Submit booking request — pending admin approval</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card step-card text-center">
                <div class="display-6 text-primary mb-3">4</div>
                <h5 class="text-white">Drive</h5>
                <p class="text-light opacity-75 small">Pick up your approved rental and enjoy India</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center">Testimonials</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card testimonial-card">
                <div class="rating-stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                <p class="text-light opacity-90">"Booked a Hyundai Creta in Bangalore. Smooth process and great ₹ pricing!"</p>
                <strong class="text-white">— Priya M., Bangalore</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card testimonial-card">
                <div class="rating-stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                <p class="text-light opacity-90">"Tata Nexon EV for my Delhi trip. Admin approval was quick. Highly recommend."</p>
                <strong class="text-white">— Amit K., Delhi</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card testimonial-card">
                <div class="rating-stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                <p class="text-light opacity-90">"Luxury BMW X1 in Mumbai at ₹8000/day — worth every rupee for business travel."</p>
                <strong class="text-white">— Sneha R., Mumbai</strong>
            </div>
        </div>
    </div>
</section>

<section class="container py-5 mb-5">
    <h2 class="section-title text-center">FAQ</h2>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item glass-card faq-card mb-2 border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">What currency do you use?</button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-light opacity-75">All prices are in Indian Rupees (₹) only. Example: ₹1200/day, ₹2500/day, ₹8000/day.</div>
                    </div>
                </div>
                <div class="accordion-item glass-card faq-card mb-2 border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">How does booking approval work?</button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-light opacity-75">Your booking stays pending until admin approves. You'll see "Booking request sent successfully. Waiting for admin approval."</div>
                    </div>
                </div>
                <div class="accordion-item glass-card faq-card mb-2 border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Which cities are covered?</button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-light opacity-75">Delhi, Mumbai, Bangalore, Hyderabad, Pune, Ahmedabad, Kolkata, Chennai, Jaipur, Surat, Lucknow, and Chandigarh.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\91896\Projects\car-rental-platform\resources\views/home.blade.php ENDPATH**/ ?>