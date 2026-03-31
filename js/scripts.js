// assets/js/scripts.js
document.addEventListener("DOMContentLoaded", function() {
    // Navbar scroll effect
    const navbar = document.querySelector('.glass-navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Simple Star Rating selection locally
    const stars = document.querySelectorAll('.rating-star-select');
    const ratingInput = document.getElementById('rating-input');

    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const val = this.getAttribute('data-value');
                ratingInput.value = val;
                
                stars.forEach(s => {
                    if (s.getAttribute('data-value') <= val) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                        s.classList.add('text-warning');
                    } else {
                        s.classList.remove('fas');
                        s.classList.remove('text-warning');
                        s.classList.add('far');
                    }
                });
            });
        });
    }
});
