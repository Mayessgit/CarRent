/* CarRent — interactions front-end */
(() => {
    'use strict';

    const money = (value) =>
        new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 3, maximumFractionDigits: 3 }).format(value) + ' TND';

    /* ----------------------------- Alertes -------------------------------- */
    document.querySelectorAll('[data-autodismiss]').forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.remove('show');
            window.setTimeout(() => alert.remove(), 400);
        }, 5200);
    });

    /* ----------------------- Navbar transparente -------------------------- */
    const navbar = document.querySelector('.navbar-cr');
    if (navbar) {
        const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 24);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* --------------------------- Révélations ------------------------------ */
    const revealTargets = document.querySelectorAll('[data-reveal]');
    if (revealTargets.length) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealTargets.forEach((target, index) => {
                target.style.transitionDelay = `${Math.min(index % 4, 3) * 70}ms`;
                observer.observe(target);
            });
        } else {
            revealTargets.forEach((target) => target.classList.add('is-visible'));
        }
    }

    /* ------------------------- Confirmation d'action ---------------------- */
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!window.confirm(element.dataset.confirm)) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        });
    });

    /* ----------------------------- Galerie -------------------------------- */
    const galleryMain = document.getElementById('gallery-main-image');
    if (galleryMain) {
        document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
            thumb.addEventListener('click', () => {
                galleryMain.src = thumb.dataset.galleryThumb;
                document.querySelectorAll('[data-gallery-thumb]').forEach((item) => item.classList.remove('is-active'));
                thumb.classList.add('is-active');
            });
        });
    }

    /* -------------------- Calcul du prix de réservation ------------------- */
    const priceForm = document.getElementById('booking-price-form');
    if (priceForm) {
        const pricePerDay = parseFloat(priceForm.dataset.pricePerDay || '0');
        const options = JSON.parse(priceForm.dataset.options || '{}');
        const startInput = priceForm.querySelector('#start_date');
        const endInput = priceForm.querySelector('#end_date');
        const daysEl = document.querySelector('[data-summary="days"]');
        const baseEl = document.querySelector('[data-summary="base"]');
        const optionsEl = document.querySelector('[data-summary="options"]');
        const totalEl = document.querySelector('[data-summary="total"]');
        const optionsList = document.querySelector('[data-summary-options]');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const compute = () => {
            if (!startInput || !endInput) return;

            const start = new Date(startInput.value);
            const end = new Date(endInput.value);

            if (isNaN(start) || isNaN(end) || end < start) {
                if (daysEl) daysEl.textContent = '—';
                return;
            }

            const days = Math.round((end - start) / 86400000) + 1;
            const base = days * pricePerDay;

            let optionsTotal = 0;
            let html = '';

            Object.entries(options).forEach(([key, definition]) => {
                const checkbox = priceForm.querySelector(`[name="options[${key}]"]`);
                if (!checkbox || !checkbox.checked) return;

                const amount = definition.per_day ? definition.fee * days : definition.fee;
                optionsTotal += amount;
                html += `<div class="line"><span>${definition.label}</span><span>${money(amount)}</span></div>`;
            });

            if (daysEl) daysEl.textContent = `${days} jour${days > 1 ? 's' : ''}`;
            if (baseEl) baseEl.textContent = `${money(pricePerDay)} × ${days} = ${money(base)}`;
            if (optionsEl) optionsEl.textContent = money(optionsTotal);
            if (totalEl) totalEl.textContent = money(base + optionsTotal);
            if (optionsList) optionsList.innerHTML = html;
        };

        const syncMinimums = () => {
            if (!startInput || !endInput) return;
            endInput.min = startInput.value;
            if (endInput.value && endInput.value < startInput.value) {
                endInput.value = startInput.value;
            }
        };

        [startInput, endInput].forEach((input) => {
            if (!input) return;
            input.addEventListener('change', () => {
                syncMinimums();
                compute();
            });
        });

        priceForm.querySelectorAll('input[type="checkbox"]').forEach((input) => {
            input.addEventListener('change', compute);
        });

        syncMinimums();
        compute();
    }

    /* ------------------------ Recherche AJAX catalogue -------------------- */
    const filterForm = document.getElementById('catalog-filters');
    const grid = document.getElementById('cars-grid');

    if (filterForm && grid) {
        const countEl = document.getElementById('cars-count');
        const paginationEl = document.getElementById('cars-pagination');
        const searchInput = filterForm.querySelector('input[name="search"]');
        let controller = null;
        let debounceTimer = null;

        const load = (url) => {
            if (controller) controller.abort();
            controller = new AbortController();

            grid.classList.add('is-loading');
            grid.style.opacity = '0.45';

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            })
                .then((response) => {
                    if (!response.ok) throw new Error('Erreur réseau');
                    return response.json();
                })
                .then((data) => {
                    grid.innerHTML = data.html;
                    grid.querySelectorAll('[data-reveal]').forEach((target) => {
                        target.classList.add('is-visible');
                    });
                    if (countEl) countEl.textContent = data.count;
                    if (paginationEl) paginationEl.innerHTML = data.pagination;
                    window.history.replaceState({}, '', url);
                })
                .catch((error) => {
                    if (error.name !== 'AbortError') {
                        window.location.href = url;
                    }
                })
                .finally(() => {
                    grid.style.opacity = '1';
                    grid.classList.remove('is-loading');
                });
        };

        const submit = (event) => {
            if (event) event.preventDefault();
            const params = new URLSearchParams(new FormData(filterForm));
            params.set('ajax', '1');
            [...params.entries()].forEach(([key, value]) => {
                if (value === '' || value === null) params.delete(key);
            });
            load(`${filterForm.action}?${params.toString()}`);
        };

        filterForm.addEventListener('submit', submit);
        filterForm.querySelectorAll('input[type="checkbox"], select').forEach((input) => {
            input.addEventListener('change', submit);
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(submit, 380);
            });
        }

        const resetButton = filterForm.querySelector('[data-reset-filters]');
        if (resetButton) {
            resetButton.addEventListener('click', () => {
                filterForm.reset();
                filterForm.querySelectorAll('input[type="checkbox"]').forEach((input) => { input.checked = false; });
                submit();
            });
        }

        // Pagination AJAX
        if (paginationEl) {
            paginationEl.addEventListener('click', (event) => {
                const link = event.target.closest('a');
                if (!link) return;
                event.preventDefault();
                load(link.href);
                grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    }

    /* --------------------------- Sidebar admin ---------------------------- */
    const shell = document.querySelector('.admin-shell');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (shell && toggle) {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            shell.classList.toggle('sidebar-open');
        });
        shell.addEventListener('click', (event) => {
            if (shell.classList.contains('sidebar-open') && !event.target.closest('.admin-sidebar')) {
                shell.classList.remove('sidebar-open');
            }
        });
    }

    /* ------------------------ Date minimale aujourd'hui ------------------- */
    document.querySelectorAll('[data-min-today]').forEach((input) => {
        if (!input.value) {
            input.min = new Date().toISOString().split('T')[0];
        }
    });
})();
