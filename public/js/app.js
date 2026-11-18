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

        toggle.addEventListener('click', function () {
            setMenuState(!menu.classList.contains('open'), false);
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenuState(false, false);
            });
        });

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

        if (!searchInput || cards.length === 0) return;

        searchInput.addEventListener('input', function () {
            const keyword = searchInput.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach(function (card) {
                const serviceName = (card.dataset.serviceName || '').toLocaleLowerCase('id');
                const matches = serviceName.includes(keyword);

                card.hidden = !matches;
                if (matches) visibleCount += 1;
            });

            if (emptyState) emptyState.hidden = visibleCount !== 0;
        });
    }

    function initRequirementChecklist() {
        const checkboxes = Array.from(document.querySelectorAll('.requirement-check'));
        const progressText = document.getElementById('progressText');
        const progressBar = document.getElementById('progressBar');
        const progressTrack = progressBar ? progressBar.closest('[role="progressbar"]') : null;

        if (checkboxes.length === 0 || !progressText || !progressBar || !progressTrack) return;

        function updateProgress() {
            const completed = checkboxes.filter(function (checkbox) {
                return checkbox.checked;
            }).length;
            const total = checkboxes.length;
            const percentage = total > 0 ? (completed / total) * 100 : 0;

            progressText.textContent = completed + '/' + total;
            progressBar.style.width = percentage + '%';
            progressTrack.setAttribute('aria-valuenow', String(completed));
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateProgress);
        });

        updateProgress();
    }

    function initBackToTop() {
        const button = document.getElementById('backToTop');
        if (!button) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let ticking = false;

        function updateVisibility() {
            button.classList.toggle('visible', window.scrollY > 420);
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

    function init() {
        initNavigation();
        initRevealAnimations();
        initServiceSearch();
        initRequirementChecklist();
        initBackToTop();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();