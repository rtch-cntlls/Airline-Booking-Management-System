(() => {
    const closeAllPickers = (except = null) => {
        document.querySelectorAll('[data-status-picker]').forEach((picker) => {
            if (picker === except) return;
            const menu = picker.querySelector('.dispatch-status-menu');
            const trigger = picker.querySelector('.dispatch-status-trigger');
            if (menu) menu.hidden = true;
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            picker.classList.remove('is-open');
        });
    };

    document.querySelectorAll('[data-status-picker]').forEach((picker) => {
        const form = picker.closest('form');
        const input = form?.querySelector('[data-status-value]');
        const trigger = picker.querySelector('.dispatch-status-trigger');
        const menu = picker.querySelector('.dispatch-status-menu');
        const label = picker.querySelector('[data-status-label]');
        const dot = picker.querySelector('[data-status-dot]');

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = menu?.hidden ?? true;
            closeAllPickers(picker);
            if (menu) menu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
            picker.classList.toggle('is-open', willOpen);
        });

        picker.querySelectorAll('.dispatch-status-option').forEach((option) => {
            option.addEventListener('click', () => {
                const nextValue = option.dataset.value || '';
                const nextDot = option.dataset.dotClass || '';

                if (input) input.value = nextValue;
                if (label) label.textContent = nextValue;
                if (dot) {
                    dot.className = `dispatch-status-dot ${nextDot}`;
                }

                closeAllPickers();

                if (form) {
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-status-picker]')) {
            closeAllPickers();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllPickers();
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    const filterForm = document.getElementById('dispatchFilterForm');
    const statusInput = document.getElementById('dispatchStatusInput');
    const searchInput = document.getElementById('dispatchSearchInput');

    if (filterForm && statusInput) {
        filterForm.querySelectorAll('[data-status-chip]').forEach((chip) => {
            chip.addEventListener('click', () => {
                statusInput.value = chip.getAttribute('data-status-chip') || '';
                filterForm.submit();
            });
        });
    }

    document.querySelector('[data-clear-search]')?.addEventListener('click', () => {
        if (!searchInput || !filterForm) return;
        searchInput.value = '';
        filterForm.submit();
    });
})();
