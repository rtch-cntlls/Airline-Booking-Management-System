(() => {
    const form = document.getElementById('cabinGeneratorForm');
    const inputRows = document.getElementById('inputRows');
    const inputColumns = document.getElementById('inputColumns');
    const previewBox = document.getElementById('liveTelemetryAlert');
    const calcSeats = document.getElementById('calcSeats');
    const calcStatus = document.getElementById('calcStatus');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const hullLimit = Number(form?.dataset.hullLimit || 0);

    const updatePreview = () => {
        if (!inputRows || !inputColumns || !previewBox || !calcSeats || !calcStatus) return;

        const rows = Number.parseInt(inputRows.value, 10) || 0;
        const selectedOption = inputColumns.options[inputColumns.selectedIndex];
        const abreast = Number.parseInt(selectedOption?.dataset.count || '0', 10) || 0;

        if (rows <= 0 || abreast <= 0) {
            previewBox.classList.add('d-none');
            return;
        }

        const total = rows * abreast;
        const overLimit = hullLimit > 0 && total > hullLimit;

        calcSeats.textContent = total.toLocaleString();
        previewBox.classList.remove('d-none', 'is-valid', 'is-over');
        calcStatus.classList.remove('text-success', 'text-danger');

        if (overLimit) {
            previewBox.classList.add('is-over');
            calcStatus.textContent = 'Exceeds hull capacity';
            calcStatus.classList.add('text-danger');
        } else {
            previewBox.classList.add('is-valid');
            calcStatus.textContent = 'Within hull limit';
            calcStatus.classList.add('text-success');
        }
    };

    inputRows?.addEventListener('input', updatePreview);
    inputColumns?.addEventListener('change', updatePreview);
    updatePreview();

    form?.addEventListener('submit', (e) => {
        const message = form.getAttribute('data-confirm') || 'Overwrite existing layout?';
        if (!window.confirm(message)) {
            e.preventDefault();
        }
    });

    document.querySelectorAll('[data-seat-toggle]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.url;
            const classKey = btn.dataset.classKey || 'economy';
            if (!url || btn.disabled) return;

            btn.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                const data = await response.json();
                if (!response.ok || !data.success) return;

                const isActive = Boolean(data.is_active);
                btn.dataset.active = isActive ? '1' : '0';
                btn.setAttribute('aria-pressed', String(isActive));

                btn.classList.remove(
                    'lopa-seat--first',
                    'lopa-seat--business',
                    'lopa-seat--economy',
                    'lopa-seat--disabled'
                );
                btn.classList.add(isActive ? `lopa-seat--${classKey}` : 'lopa-seat--disabled');
            } catch (err) {
                console.error('Failed to toggle seat status:', err);
            } finally {
                btn.disabled = false;
            }
        });
    });
})();
