/*
 * Caruselul de pe prima pagina: sageti, puncte si trecere automata la urmatorul slide.
 * Fiecare slide este mereu in pagina; doar cel cu clasa "is-active" este vizibil.
 */
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('[data-carousel]');

    if (!carousel) {
        return;
    }

    const slides = carousel.querySelectorAll('.carousel-slide');
    const dots = carousel.querySelectorAll('[data-carousel-dot]');
    const prevButton = carousel.querySelector('[data-carousel-prev]');
    const nextButton = carousel.querySelector('[data-carousel-next]');
    const AUTOPLAY_MS = 5000;

    let current = 0;
    let timer = null;

    function showSlide(index) {
        // Dupa ultimul slide revenim la primul, iar inainte de primul mergem la ultimul
        current = (index + slides.length) % slides.length;

        slides.forEach(function (slide, i) {
            slide.classList.toggle('is-active', i === current);
        });
        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === current);
        });
    }

    function startAutoplay() {
        stopAutoplay();
        timer = setInterval(function () {
            showSlide(current + 1);
        }, AUTOPLAY_MS);
    }

    function stopAutoplay() {
        clearInterval(timer);
    }

    if (slides.length < 2) {
        return;
    }

    prevButton.addEventListener('click', function () {
        showSlide(current - 1);
        startAutoplay();
    });

    nextButton.addEventListener('click', function () {
        showSlide(current + 1);
        startAutoplay();
    });

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            showSlide(i);
            startAutoplay();
        });
    });

    // Cat timp mouse-ul e pe carusel, nu schimbam singuri slide-ul
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);

    startAutoplay();
});