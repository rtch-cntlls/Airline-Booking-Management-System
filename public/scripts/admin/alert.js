(() => {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.sky-alert-close[data-bs-dismiss="alert"]');
        if (!btn) return;

        const alertEl = btn.closest('.sky-alert');
        if (!alertEl) return;

        if (window.bootstrap?.Alert) {
            const instance = window.bootstrap.Alert.getOrCreateInstance(alertEl);
            instance.close();
            return;
        }

        alertEl.classList.remove('show');
        alertEl.remove();
    });
})();
