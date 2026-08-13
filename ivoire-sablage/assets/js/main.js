// Main Interactive Components for Ivoire Sablage Theme

document.addEventListener('DOMContentLoaded', function() {

    // ==========================================
    // 1. HERO SLIDER INTERACTION
    // ==========================================
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-slider-dot');
    const prevBtn = document.querySelector('.hero-slider-prev');
    const nextBtn = document.querySelector('.hero-slider-next');

    if (slides.length > 0) {
        let currentSlide = 0;
        let sliderInterval = null;
        const intervalTime = 6000; // 6 seconds auto-rotation

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            if (index >= slides.length) currentSlide = 0;
            else if (index < 0) currentSlide = slides.length - 1;
            else currentSlide = index;

            slides[currentSlide].classList.add('active');
            if (dots[currentSlide]) dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            sliderInterval = setInterval(nextSlide, intervalTime);
        }

        function stopAutoplay() {
            if (sliderInterval) {
                clearInterval(sliderInterval);
                sliderInterval = null;
            }
        }

        // Navigation clicks
        if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); startAutoplay(); });
        if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); startAutoplay(); });

        // Dots navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startAutoplay();
            });
        });

        // Pause on Hover
        const sliderContainer = document.querySelector('.hero-slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
        }

        // Start init
        showSlide(0);
        startAutoplay();
    }


    // ==========================================
    // 2. INTERACTIVE BEFORE/AFTER SLIDER (Avant / Après)
    // ==========================================
    const baContainers = document.querySelectorAll('.before-after-container');

    baContainers.forEach(container => {
        const afterImage = container.querySelector('.ba-after');
        const handle = container.querySelector('.ba-handle');

        if (!afterImage || !handle) return;

        let isDragging = false;

        function setSliderPosition(xPercentage) {
            // Keep bounds between 0% and 100%
            const percentage = Math.max(0, Math.min(100, xPercentage));
            afterImage.style.width = percentage + '%';
            handle.style.left = percentage + '%';
        }

        function getXCoordinate(event) {
            const rect = container.getBoundingClientRect();
            const clientX = event.touches ? event.touches[0].clientX : event.clientX;
            const x = clientX - rect.left;
            return (x / rect.width) * 100;
        }

        function onStart(e) {
            isDragging = true;
            onMove(e);
        }

        function onMove(e) {
            if (!isDragging) return;
            e.preventDefault();
            const xPercentage = getXCoordinate(e);
            setSliderPosition(xPercentage);
        }

        function onEnd() {
            isDragging = false;
        }

        // Mouse Events
        handle.addEventListener('mousedown', onStart);
        window.addEventListener('mousemove', onMove);
        window.addEventListener('mouseup', onEnd);

        // Touch Events
        handle.addEventListener('touchstart', onStart, { passive: false });
        window.addEventListener('touchmove', onMove, { passive: false });
        window.addEventListener('touchend', onEnd);

        // Click on Container to move
        container.addEventListener('click', function(e) {
            if (e.target === handle || handle.contains(e.target)) return;
            const xPercentage = getXCoordinate(e);
            setSliderPosition(xPercentage);
        });
    });


    // ==========================================
    // 3. PORTFOLIO ISOTOPE-LIKE FILTERING (Tous | Sablage | ...)
    // ==========================================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    if (filterButtons.length > 0 && portfolioItems.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Toggle active button class
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                portfolioItems.forEach(item => {
                    if (filterValue === 'all') {
                        item.style.display = 'block';
                        // Add fade-in animation
                        item.style.opacity = '0';
                        setTimeout(() => { item.style.opacity = '1'; item.style.transition = 'opacity 0.4s ease'; }, 10);
                    } else {
                        const categories = item.getAttribute('data-categories') ? item.getAttribute('data-categories').split(' ') : [];
                        if (categories.includes(filterValue)) {
                            item.style.display = 'block';
                            item.style.opacity = '0';
                            setTimeout(() => { item.style.opacity = '1'; item.style.transition = 'opacity 0.4s ease'; }, 10);
                        } else {
                            item.style.display = 'none';
                        }
                    }
                });
            });
        });
    }


    // ==========================================
    // 4. TESTIMONIALS AUTO-ROTATION SLIDER
    // ==========================================
    const testimonialSlides = document.querySelectorAll('.testimonial-slide');
    const testimonialDots = document.querySelectorAll('.testimonial-dot');
    const testimonialWrapper = document.querySelector('.testimonials-wrapper');

    if (testimonialSlides.length > 0 && testimonialWrapper) {
        let currentTestimonial = 0;
        let testimonialInterval = null;

        function showTestimonial(index) {
            if (index >= testimonialSlides.length) currentTestimonial = 0;
            else if (index < 0) currentTestimonial = testimonialSlides.length - 1;
            else currentTestimonial = index;

            // Slide transition using horizontal translation
            const movePercentage = -currentTestimonial * 100;
            testimonialWrapper.style.transform = `translateX(${movePercentage}%)`;

            // Update dots
            testimonialDots.forEach(dot => dot.classList.remove('active'));
            if (testimonialDots[currentTestimonial]) testimonialDots[currentTestimonial].classList.add('active');
        }

        function nextTestimonial() {
            showTestimonial(currentTestimonial + 1);
        }

        function startTestimonialTimer() {
            stopTestimonialTimer();
            testimonialInterval = setInterval(nextTestimonial, 5000); // Rotate every 5s
        }

        function stopTestimonialTimer() {
            if (testimonialInterval) {
                clearInterval(testimonialInterval);
                testimonialInterval = null;
            }
        }

        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showTestimonial(index);
                startTestimonialTimer();
            });
        });

        // Pause timer on hover
        const testimonialContainer = document.querySelector('.testimonials-slider-container');
        if (testimonialContainer) {
            testimonialContainer.addEventListener('mouseenter', stopTestimonialTimer);
            testimonialContainer.addEventListener('mouseleave', startTestimonialTimer);
        }

        showTestimonial(0);
        startTestimonialTimer();
    }

});
