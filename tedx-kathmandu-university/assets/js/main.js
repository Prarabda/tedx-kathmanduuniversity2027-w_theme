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

    // Previous Events dropdown & nested event action submenu (click + hover)
    var dropdowns = document.querySelectorAll('.nav-dropdown');
    function closeAllDropdowns() {
        dropdowns.forEach(function (dd) {
            dd.classList.remove('is-open');
            var ddToggle = dd.querySelector('.nav-dropdown-toggle');
            if (ddToggle) ddToggle.setAttribute('aria-expanded', 'false');
            dd.querySelectorAll('.nav-subdropdown').forEach(function (sub) {
                sub.classList.remove('is-open');
                var subToggle = sub.querySelector('.nav-subdropdown-toggle');
                if (subToggle) subToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    dropdowns.forEach(function (dd) {
        var ddToggle = dd.querySelector('.nav-dropdown-toggle');
        if (ddToggle) {
            ddToggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var willOpen = !dd.classList.contains('is-open');
                closeAllDropdowns();
                if (willOpen) {
                    dd.classList.add('is-open');
                    ddToggle.setAttribute('aria-expanded', 'true');
                }
            });
        }

        dd.querySelectorAll('.nav-subdropdown-toggle').forEach(function (subToggle) {
            subToggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var parentSub = subToggle.closest('.nav-subdropdown');
                if (!parentSub) return;
                var willOpen = !parentSub.classList.contains('is-open');
                dd.querySelectorAll('.nav-subdropdown').forEach(function (sub) {
                    sub.classList.remove('is-open');
                    var btn = sub.querySelector('.nav-subdropdown-toggle');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                });
                if (willOpen) {
                    parentSub.classList.add('is-open');
                    subToggle.setAttribute('aria-expanded', 'true');
                }
            });
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.nav-dropdown')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });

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
