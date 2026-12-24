(() => {
    const editModalEl = document.getElementById('editAirportModal');
    const editForm = document.getElementById('editForm');

    document.querySelectorAll('[data-edit-station]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!editForm || !editModalEl || !window.bootstrap?.Modal) return;

            editForm.action = btn.dataset.action || '';

            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.value = val ?? '';
            };

            setVal('edit_iata_code', btn.dataset.iata);
            setVal('edit_name', btn.dataset.name);
            setVal('edit_city', btn.dataset.city);
            setVal('edit_country', btn.dataset.country);
            setVal('edit_timezone', btn.dataset.timezone);

            window.bootstrap.Modal.getOrCreateInstance(editModalEl).show();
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
})();
