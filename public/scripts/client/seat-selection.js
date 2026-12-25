(() => {
    const form = document.querySelector('form[data-seat-form]');
    const submitBtn = document.getElementById('submitBookingBtn');
    const radioNodes = document.querySelectorAll('.seat-radio');
    const viewPrice = document.getElementById('ledgerPriceView');
    const textSeatView = document.getElementById('ledgerSeatNumber');
    const elementClassBadge = document.getElementById('ledgerClassBadge');

    const syncLedger = (inputElement) => {
        if (!inputElement) return;

        const fare = parseFloat(inputElement.dataset.calculatedFare || '0');
        const cabinClass = (inputElement.dataset.class || 'economy').toLowerCase();
        const seatNo = inputElement.dataset.seatNumber || '--';

        if (viewPrice) {
            viewPrice.textContent = fare.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }

        if (textSeatView) {
            textSeatView.textContent = seatNo;
        }

        if (elementClassBadge) {
            const label = cabinClass.charAt(0).toUpperCase() + cabinClass.slice(1);
            elementClassBadge.textContent = `${label} Class`;
            elementClassBadge.className = 'cabin-badge';

            if (cabinClass === 'first') {
                elementClassBadge.classList.add('cabin-badge--first');
            } else if (cabinClass === 'business') {
                elementClassBadge.classList.add('cabin-badge--business');
            } else {
                elementClassBadge.classList.add('cabin-badge--economy');
            }
        }
    };

    radioNodes.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked) {
                syncLedger(radio);
            }
        });
    });

    const initialChecked = document.querySelector('.seat-radio:checked');
    if (initialChecked) {
        syncLedger(initialChecked);
    }

    if (form && submitBtn) {
        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
        });
    }
})();
