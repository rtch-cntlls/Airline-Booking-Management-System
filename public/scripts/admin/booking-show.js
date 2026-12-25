(() => {
    const form = document.querySelector('[data-override-form]');
    if (!form) return;

    const actionSelect = form.querySelector('[data-override-action]');
    const amountGroup = form.querySelector('[data-override-amount-group]');
    const amountLabel = form.querySelector('[data-override-amount-label]');
    const amountInput = document.getElementById('overrideAmountInput');

    const syncOverrideFields = () => {
        const action = actionSelect?.value || 'modify_price';
        const maxRefund = amountInput?.dataset.maxRefund ?? '';
        const defaultTotal = amountInput?.dataset.defaultTotal ?? '';

        if (!amountGroup || !amountInput) return;

        if (action === 'cancel') {
            amountGroup.hidden = true;
            amountInput.disabled = true;
            amountInput.removeAttribute('name');
            return;
        }

        amountGroup.hidden = false;
        amountInput.disabled = false;

        if (action === 'refund') {
            amountInput.name = 'refund_amount';
            if (maxRefund !== '') amountInput.max = maxRefund;
            if (amountLabel) amountLabel.textContent = 'Refund Amount (PHP)';
        } else {
            amountInput.name = 'new_total';
            amountInput.removeAttribute('max');
            if (amountLabel) amountLabel.textContent = 'New Total (PHP)';
            if (amountInput.value === '' && defaultTotal !== '') {
                amountInput.value = defaultTotal;
            }
        }
    };

    actionSelect?.addEventListener('change', syncOverrideFields);
    syncOverrideFields();
})();
