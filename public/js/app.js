document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) closeBtn.click();
        }, 5000);
    });

    const ratingInputs = document.querySelectorAll('.rating-input');
    ratingInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            const stars = document.querySelectorAll('.rating-star');
            const val = parseInt(this.value);
            stars.forEach(function (star, i) {
                star.classList.toggle('bi-star-fill', i < val);
                star.classList.toggle('bi-star', i >= val);
            });
        });
    });
});
