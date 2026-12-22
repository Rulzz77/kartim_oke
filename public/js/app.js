/* KARTIM OKE — lightweight interactions, no third-party runtime dependencies. */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    function initNavigation() {
        const toggle = document.getElementById('menuToggle');
        const menu = document.getElementById('navMenu');

        if (!toggle || !menu) return;

        const mobileQuery = window.matchMedia('(max-width: 768px)');

        function setMenuState(open, returnFocus) {
            menu.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
            toggle.innerHTML = open
                ? '<i class="bi bi-x-lg" aria-hidden="true"></i>'
                : '<i class="bi bi-list" aria-hidden="true"></i>';

            document.body.classList.toggle('menu-open', open && mobileQuery.matches);

            if (returnFocus) toggle.focus();
        }

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            const shouldOpen = !menu.classList.contains('open');
            setMenuState(shouldOpen, false);
        });

        menu.addEventListener('click', function (event) {
            const link = event.target.closest('a');
            if (link && menu.contains(link)) {
                setMenuState(false, false);
            }
        });

        /* Use a single state function for reliable mobile menu toggling. */
        toggle.setAttribute('aria-controls', menu.id);
        menu.setAttribute('aria-label', 'Navigasi utama');

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menu.classList.contains('open')) {
                setMenuState(false, true);
            }
        });

        document.addEventListener('click', function (event) {
            if (
                menu.classList.contains('open') &&
                !menu.contains(event.target) &&
                !toggle.contains(event.target)
            ) {
                setMenuState(false, false);
            }
        });

        const handleViewportChange = function (event) {
            if (!event.matches) setMenuState(false, false);
        };

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', handleViewportChange);
        } else if (typeof mobileQuery.addListener === 'function') {
            // Safari versions before MediaQueryList.addEventListener.
            mobileQuery.addListener(handleViewportChange);
        }
    }


    function prepareRevealElements() {
        const selectors = [
            '.quick-card',
            '.service-card',
            '.home-local-fact',
            '.home-faq-card',
            '.infographic-home-item',
            '.infographic-summary-card',
            '.contact-item',
            '.vision-card',
            '.mission-card',
            '.area-location-card',
            '.area-statistics-card',
            '.area-map-card',
            '.area-boundaries-card',
            '.org-leader-card',
            '.org-secretariat-card',
            '.org-department-card',
            '.profile-image',
            '.profile-content',
            '.contact-visual',
            '.detail-main',
            '.sidebar-card',
            '.section-heading',
            '.intro-label',
            '.intro-text',
            '.home-local-copy',
            '.home-local-facts',
            '.contact-information'
        ];

        document.querySelectorAll(selectors.join(',')).forEach(function (element) {
            if (!element.hasAttribute('data-reveal')) {
                element.setAttribute('data-reveal', '');
            }
        });
    }

    function initScrollEffects() {
        const navbar = document.querySelector('.navbar');
        const progress = document.querySelector('#scrollProgress span');
        let ticking = false;

        function updateScrollState() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
            const scrollableHeight = Math.max(
                1,
                document.documentElement.scrollHeight - window.innerHeight
            );

            if (navbar) navbar.classList.toggle('is-scrolled', scrollTop > 12);
            if (progress) {
                const progressRatio = Math.min(1, Math.max(0, scrollTop / scrollableHeight));
                progress.style.transform = 'scaleX(' + progressRatio + ')';
            }

            ticking = false;
        }

        function requestUpdate() {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(updateScrollState);
        }

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate, { passive: true });
        updateScrollState();
    }

    function initRevealAnimations() {
        const elements = Array.from(document.querySelectorAll('[data-reveal]'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reduceMotion || !('IntersectionObserver' in window)) {
            elements.forEach(function (element) {
                element.classList.add('revealed');
            });
            return;
        }

        elements.forEach(function (element) {
            const siblings = Array.from(element.parentElement.children).filter(function (sibling) {
                return sibling.hasAttribute('data-reveal');
            });
            const index = Math.max(0, siblings.indexOf(element));
            element.style.setProperty('--reveal-delay', Math.min(index * 65, 260) + 'ms');
        });

        const observer = new IntersectionObserver(function (entries, activeObserver) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('revealed');
                activeObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });

        elements.forEach(function (element) {
            observer.observe(element);
        });
    }

    function initServiceSearch() {
        const searchInput = document.getElementById('serviceSearch');
        const cards = Array.from(document.querySelectorAll('[data-service-name]'));
        const emptyState = document.getElementById('emptySearch');
        const status = document.getElementById('serviceSearchStatus');
        const clearButton = document.getElementById('clearServiceSearch');

        if (!searchInput || cards.length === 0) return;

        function updateResults() {
            const keyword = searchInput.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach(function (card) {
                const searchableText = (card.dataset.serviceName || '').toLocaleLowerCase('id');
                const matches = searchableText.includes(keyword);

                card.hidden = !matches;
                if (matches) visibleCount += 1;
            });

            if (emptyState) emptyState.hidden = visibleCount !== 0;
            if (clearButton) clearButton.hidden = keyword.length === 0;

            if (status) {
                status.textContent = keyword
                    ? visibleCount + ' dari ' + cards.length + ' layanan cocok dengan pencarian.'
                    : cards.length + ' layanan tersedia. Pilih salah satu untuk melihat persyaratannya.';
            }
        }

        searchInput.addEventListener('input', updateResults);

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && searchInput.value !== '') {
                searchInput.value = '';
                updateResults();
            }
        });

        if (clearButton) {
            clearButton.addEventListener('click', function () {
                searchInput.value = '';
                updateResults();
                searchInput.focus();
            });
        }

        updateResults();
    }

    function initBackToTop() {
        const button = document.getElementById('backToTop');
        if (!button) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let ticking = false;

        function updateVisibility() {
            const isVisible = window.scrollY > 420;
            button.classList.toggle('visible', isVisible);
            button.setAttribute('aria-hidden', isVisible ? 'false' : 'true');
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(updateVisibility);
        }, { passive: true });

        button.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: reduceMotion ? 'auto' : 'smooth'
            });
        });

        updateVisibility();
    }


    function initInfographicAnimations() {
        const infographic = document.querySelector('.infographic-summary-grid');
        if (!infographic) return;

        const counters = Array.from(document.querySelectorAll('.infographic-counter[data-count-to]'));
        const donut = document.querySelector('.infographic-demographic-panel [data-animate-share]');
        const panel = document.querySelector('.infographic-demographic-panel');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const hasObserver = 'IntersectionObserver' in window;
        const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

        function setFinalValues() {
            counters.forEach(function (element) {
                const value = Number(element.dataset.countTo);
                if (Number.isFinite(value)) element.textContent = formatter.format(value);
            });

            if (donut) {
                const share = Number(donut.dataset.animateShare);
                if (Number.isFinite(share)) donut.style.setProperty('--male-share', share + '%');
            }

            if (panel) panel.classList.add('is-animated');
        }

        function animateCounter(element) {
            if (element.dataset.countAnimated === 'true') return;
            const target = Number(element.dataset.countTo);
            if (!Number.isFinite(target) || target < 0) return;

            element.dataset.countAnimated = 'true';
            const start = performance.now();
            const duration = 950;

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                element.textContent = formatter.format(target * eased);

                if (progress < 1) {
                    window.requestAnimationFrame(tick);
                } else {
                    element.textContent = formatter.format(target);
                }
            }

            element.textContent = formatter.format(0);
            window.requestAnimationFrame(tick);
        }

        function animateDonut() {
            if (!donut || donut.dataset.shareAnimated === 'true') return;
            const target = Number(donut.dataset.animateShare);
            if (!Number.isFinite(target)) return;

            donut.dataset.shareAnimated = 'true';
            const start = performance.now();
            const duration = 1050;

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                donut.style.setProperty('--male-share', (target * eased).toFixed(3) + '%');

                if (progress < 1) {
                    window.requestAnimationFrame(tick);
                } else {
                    donut.style.setProperty('--male-share', target + '%');
                }
            }

            donut.style.setProperty('--male-share', '0%');
            window.requestAnimationFrame(tick);
        }

        if (reduceMotion || !hasObserver) {
            setFinalValues();
            return;
        }

        counters.forEach(function (element) {
            element.textContent = formatter.format(0);
        });
        if (donut) donut.style.setProperty('--male-share', '0%');

        const observer = new IntersectionObserver(function (entries, activeObserver) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;

                const element = entry.target;
                if (element.matches('.infographic-counter[data-count-to]')) {
                    animateCounter(element);
                } else if (element.matches('[data-animate-share]')) {
                    animateDonut();
                } else if (element.matches('.infographic-demographic-panel')) {
                    element.classList.add('is-animated');
                }

                activeObserver.unobserve(element);
            });
        }, {
            threshold: 0.2,
            rootMargin: '0px 0px -30px 0px'
        });

        counters.forEach(function (element) {
            observer.observe(element);
        });
        if (donut) observer.observe(donut);
        if (panel) observer.observe(panel);
    }

    function init() {
        initNavigation();
        initScrollEffects();
        prepareRevealElements();
        initRevealAnimations();
        initInfographicAnimations();
        initServiceSearch();
        initBackToTop();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();