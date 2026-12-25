(() => {
    document.querySelectorAll('[data-select-flight-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            btn.disabled = true;
            btn.textContent = 'Continuing...';
        });
    });
})();
