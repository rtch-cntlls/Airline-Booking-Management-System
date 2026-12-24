(() => {
    const editModalEl = document.getElementById('editfleetModal');
    const editForm = document.getElementById('editForm');

    document.querySelectorAll('[data-edit-fleet]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!editForm || !editModalEl || !window.bootstrap?.Modal) return;

            editForm.action = btn.dataset.action || '';

            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.value = val ?? '';
            };

            setVal('edit_tail_number', btn.dataset.tailNumber);
            setVal('edit_model', btn.dataset.model);
            setVal('edit_total_capacity', btn.dataset.totalCapacity);
            setVal('edit_status', btn.dataset.status);

            window.bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        });
    });

    const filterForm = document.getElementById('fleetFilterForm');
    const statusInput = document.getElementById('fleetStatusInput');

    const closeFleetPickers = (except = null) => {
        document.querySelectorAll('[data-fleet-picker]').forEach((picker) => {
            if (picker === except) return;
            const menu = picker.querySelector('.fleet-filter-menu');
            const trigger = picker.querySelector('.fleet-filter-trigger');
            if (menu) menu.hidden = true;
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            picker.classList.remove('is-open');
        });
    };

    document.querySelectorAll('[data-fleet-picker]').forEach((picker) => {
        const trigger = picker.querySelector('.fleet-filter-trigger');
        const menu = picker.querySelector('.fleet-filter-menu');
        const label = picker.querySelector('[data-fleet-label]');
        const dot = picker.querySelector('[data-fleet-dot]');

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = menu?.hidden ?? true;
            closeFleetPickers(picker);
            if (menu) menu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
            picker.classList.toggle('is-open', willOpen);
        });

        picker.querySelectorAll('.fleet-filter-option').forEach((option) => {
            option.addEventListener('click', () => {
                const nextValue = option.dataset.value ?? '';
                const nextDot = option.dataset.dotClass || 'fleet-dot--all';
                const text = option.querySelector('span:nth-child(2)')?.textContent?.trim() || 'All Statuses';

                if (statusInput) statusInput.value = nextValue;
                if (label) label.textContent = text;
                if (dot) dot.className = `fleet-filter-dot ${nextDot}`;

                picker.querySelectorAll('.fleet-filter-option').forEach((opt) => {
                    const selected = opt === option;
                    opt.classList.toggle('is-selected', selected);
                    opt.setAttribute('aria-selected', String(selected));
                });

                closeFleetPickers();

                if (filterForm) {
                    if (typeof filterForm.requestSubmit === 'function') {
                        filterForm.requestSubmit();
                    } else {
                        filterForm.submit();
                    }
                }
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-fleet-picker]')) {
            closeFleetPickers();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeFleetPickers();
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });
})();
