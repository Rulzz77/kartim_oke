// Aktifkan efek berbasis JavaScript hanya ketika file ini benar-benar berjalan.
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. MOBILE NAVBAR
    // =====================================

    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {

        menuToggle.addEventListener('click', function () {

            navMenu.classList.toggle('open');

            const isOpen = navMenu.classList.contains('open');

            menuToggle.setAttribute('aria-expanded', isOpen);

            menuToggle.innerHTML = isOpen
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';

        });

        // Tutup menu setelah link diklik
        navMenu.querySelectorAll('a').forEach(function (link) {

            link.addEventListener('click', function () {

                navMenu.classList.remove('open');

                menuToggle.setAttribute('aria-expanded', 'false');

                menuToggle.innerHTML = '<i class="bi bi-list"></i>';

            });

        });

    }


    // =====================================
    // 2. SCROLL REVEAL ANIMATION
    // =====================================

    const revealElements = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add('revealed');

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.1
        });

        revealElements.forEach(function (element) {

            observer.observe(element);

        });

    } else {

        revealElements.forEach(function (element) {

            element.classList.add('revealed');

        });

    }


    // =====================================
    // 3. SEARCH LAYANAN
    // =====================================

    const searchInput = document.getElementById('serviceSearch');

    const serviceCards = document.querySelectorAll('[data-service-name]');

    const emptySearch = document.getElementById('emptySearch');

    if (searchInput) {

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            let visibleCount = 0;

            serviceCards.forEach(function (card) {

                const serviceName = card.dataset.serviceName.toLowerCase();

                const match = serviceName.includes(keyword);

                card.style.display = match ? '' : 'none';

                if (match) {
                    visibleCount++;
                }

            });

            if (emptySearch) {

                emptySearch.hidden = visibleCount !== 0;

            }

        });

    }


    // =====================================
    // 4. CHECKLIST PERSYARATAN
    // =====================================

    const checkboxes = document.querySelectorAll('.requirement-check');

    const progressText = document.getElementById('progressText');

    const progressBar = document.getElementById('progressBar');

    if (checkboxes.length > 0 && progressText && progressBar) {

        function updateProgress() {

            const total = checkboxes.length;

            const checked = document.querySelectorAll(
                '.requirement-check:checked'
            ).length;

            const percentage = (checked / total) * 100;

            progressText.textContent = checked + '/' + total;

            progressBar.style.width = percentage + '%';

        }

        checkboxes.forEach(function (checkbox) {

            checkbox.addEventListener('change', updateProgress);

        });

        updateProgress();

    }


});