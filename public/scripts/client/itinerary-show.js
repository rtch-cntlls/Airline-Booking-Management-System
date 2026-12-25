(() => {
    const cancelForm = document.querySelector('form[data-cancel-booking-form]');
    if (!cancelForm) return;

    cancelForm.addEventListener('submit', (event) => {
        const confirmed = window.confirm(
            'Cancel this entire booking? Your assigned seat will be released back to available inventory.'
        );

        if (!confirmed) {
            event.preventDefault();
            return;
        }

        const submitBtn = cancelForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
        }
    });
})();
