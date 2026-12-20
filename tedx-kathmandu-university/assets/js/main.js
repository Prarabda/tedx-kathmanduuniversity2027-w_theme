(function () {
    'use strict';

    var toggle = document.querySelector('.menu-toggle');
    var nav = document.querySelector('.main-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            nav.classList.toggle('is-open');
        });
    }

    // Speakers Carousel with center zoom-in & 5.5s auto-scroll
    var carousels = document.querySelectorAll('.speakers-carousel');
    carousels.forEach(function (carousel) {
        var track = carousel.querySelector('.speakers-track');
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('.carousel-slide'));
        var prevBtn = carousel.querySelector('.carousel-prev');
        var nextBtn = carousel.querySelector('.carousel-next');
        var dotsWrap = carousel.querySelector('.carousel-dots');
        if (!track || slides.length === 0) return;

        var rawDelay = parseInt(carousel.getAttribute('data-autoplay'), 10);
        var delay = isNaN(rawDelay) ? 5500 : rawDelay;
        var current = Math.floor(slides.length / 2);
        var timer = null;

        // Build dots
        var dots = slides.map(function (_, i) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'carousel-dot';
            dot.setAttribute('aria-label', 'Go to speaker ' + (i + 1));
            dot.addEventListener('click', function () {
                goTo(i);
                restart();
            });
            if (dotsWrap) dotsWrap.appendChild(dot);
            return dot;
        });

        function update() {
            var viewport = carousel.querySelector('.speakers-viewport');
            if (!viewport) return;
            var activeSlide = slides[current];
            var vpWidth = viewport.offsetWidth;
            var slideCenter = activeSlide.offsetLeft + activeSlide.offsetWidth / 2;
            var offset = vpWidth / 2 - slideCenter;

            track.style.transform = 'translateX(' + offset + 'px)';

            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === current);
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === current);
            });
        }

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            update();
        }

        function start() {
            if (slides.length <= 1 || delay <= 0) return;
            stop();
            timer = setInterval(function () {
                goTo(current + 1);
            }, delay);
        }

        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function restart() {
            stop();
            start();
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(current - 1);
                restart();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(current + 1);
                restart();
            });
        }

        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        window.addEventListener('resize', update);

        // Initial position after layout settles
        requestAnimationFrame(update);
        start();
    });
})();
