(() => {
    document.querySelectorAll('select[data-auto-submit="true"]').forEach((select) => {
        select.addEventListener('change', () => {
            select.form?.submit();
        });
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
