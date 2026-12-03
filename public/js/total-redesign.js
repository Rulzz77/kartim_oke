/* KARTIM OKE total redesign interactions — no third-party runtime dependencies. */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    function initNavigation() {
        const button = document.getElementById('menuToggle');
        const nav = document.getElementById('primaryNavigation');
        if (!button || !nav) return;

        function setOpen(open, returnFocus) {
            nav.classList.toggle('is-open', open);
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            button.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
            document.body.classList.toggle('kt-menu-open', open);
            if (returnFocus) button.focus();
        }

        button.addEventListener('click', function () {
            setOpen(button.getAttribute('aria-expanded') !== 'true', false);
        });

        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) setOpen(false, false);
        });

        document.addEventListener('click', function (event) {
            if (nav.classList.contains('is-open') && !nav.contains(event.target) && !button.contains(event.target)) {
                setOpen(false, false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && nav.classList.contains('is-open')) setOpen(false, true);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) setOpen(false, false);
        }, { passive: true });
    }

    function initReveal() {
        const elements = Array.from(document.querySelectorAll('[data-reveal]'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!elements.length) return;

        if (reduceMotion || !('IntersectionObserver' in window)) {
            elements.forEach(function (element) { element.classList.add('is-visible'); });
            return;
        }

        const parentGroups = new Map();
        elements.forEach(function (element) {
            const parent = element.parentElement;
            const siblings = parentGroups.get(parent) || [];
            siblings.push(element);
            parentGroups.set(parent, siblings);
        });
        parentGroups.forEach(function (siblings) {
            siblings.forEach(function (element, index) {
                element.style.setProperty('--kt-delay', Math.min(index * 75, 300) + 'ms');
            });
        });

        const observer = new IntersectionObserver(function (entries, activeObserver) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                activeObserver.unobserve(entry.target);
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -35px 0px' });

        elements.forEach(function (element) { observer.observe(element); });
    }

    function initScrollChrome() {
        const header = document.getElementById('siteHeader');
        const progress = document.querySelector('#scrollProgress span');
        const backTop = document.getElementById('backToTop');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let ticking = false;

        function update() {
            const top = window.scrollY || document.documentElement.scrollTop || 0;
            const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            if (header) header.classList.toggle('is-scrolled', top > 12);
            if (progress) progress.style.transform = 'scaleX(' + Math.min(1, Math.max(0, top / max)) + ')';
            if (backTop) {
                const visible = top > 420;
                backTop.classList.toggle('is-visible', visible);
                backTop.setAttribute('aria-hidden', visible ? 'false' : 'true');
            }
            ticking = false;
        }

        function requestUpdate() {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(update);
        }

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate, { passive: true });
        if (backTop) {
            backTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
            });
        }
        update();
    }

    function initServiceDirectory() {
        const input = document.getElementById('serviceSearch');
        const cards = Array.from(document.querySelectorAll('[data-service-card]'));
        const status = document.getElementById('serviceSearchStatus');
        const clear = document.getElementById('clearServiceSearch');
        const empty = document.getElementById('emptySearch');
        const reset = document.getElementById('resetServiceFilters');
        const filterButtons = Array.from(document.querySelectorAll('[data-category-filter]'));
        if (!input || !cards.length) return;

        let activeCategory = 'all';

        function applyFilters() {
            const query = input.value.trim().toLocaleLowerCase('id');
            let visible = 0;

            cards.forEach(function (card) {
                const text = (card.dataset.serviceName || '').toLocaleLowerCase('id');
                const category = card.dataset.category || '';
                const matchesText = !query || text.includes(query);
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                const show = matchesText && matchesCategory;
                card.hidden = !show;
                if (show) visible += 1;
            });

            if (empty) empty.hidden = visible !== 0;
            if (clear) clear.hidden = query.length === 0;
            if (status) {
                status.textContent = query || activeCategory !== 'all'
                    ? visible + ' dari ' + cards.length + ' layanan ditampilkan.'
                    : cards.length + ' layanan tersedia. Pilih layanan untuk melihat persyaratannya.';
            }
        }

        function selectCategory(value) {
            activeCategory = value;
            filterButtons.forEach(function (button) {
                const selected = button.dataset.categoryFilter === value;
                button.classList.toggle('is-selected', selected);
                button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
            applyFilters();
        }

        input.addEventListener('input', applyFilters);
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && input.value) {
                input.value = '';
                applyFilters();
            }
        });
        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                selectCategory(button.dataset.categoryFilter || 'all');
            });
        });
        if (clear) {
            clear.addEventListener('click', function () {
                input.value = '';
                applyFilters();
                input.focus();
            });
        }
        if (reset) {
            reset.addEventListener('click', function () {
                input.value = '';
                selectCategory('all');
                input.focus();
            });
        }
        applyFilters();
    }

    function initCounters() {
        const elements = Array.from(document.querySelectorAll('[data-count]'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

        function setFinal(element) {
            const target = Number(element.dataset.count);
            if (Number.isFinite(target)) element.textContent = formatter.format(target);
        }
        function animate(element) {
            if (element.dataset.counted === 'true') return;
            const target = Number(element.dataset.count);
            if (!Number.isFinite(target) || target < 0) return;
            element.dataset.counted = 'true';
            const start = performance.now();
            const duration = 900;
            function frame(now) {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                element.textContent = formatter.format(Math.round(target * eased));
                if (progress < 1) window.requestAnimationFrame(frame);
                else element.textContent = formatter.format(target);
            }
            window.requestAnimationFrame(frame);
        }

        if (reduceMotion || !('IntersectionObserver' in window)) {
            elements.forEach(setFinal);
            return;
        }
        const observer = new IntersectionObserver(function (entries, activeObserver) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                animate(entry.target);
                activeObserver.unobserve(entry.target);
            });
        }, { threshold: 0.35 });
        elements.forEach(function (element) { observer.observe(element); });
    }

    function init() {
        initNavigation();
        initReveal();
        initScrollChrome();
        initServiceDirectory();
        initCounters();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();