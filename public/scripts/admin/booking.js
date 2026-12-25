(() => {
    const filterForm = document.getElementById('bookingFilterForm');
    const statusInput = document.getElementById('bookingStatusInput');

    const closePickers = (except = null) => {
        document.querySelectorAll('[data-booking-picker]').forEach((picker) => {
            if (picker === except) return;
            const menu = picker.querySelector('.booking-filter-menu');
            const trigger = picker.querySelector('.booking-filter-trigger');
            if (menu) menu.hidden = true;
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            picker.classList.remove('is-open');
        });
    };

    document.querySelectorAll('[data-booking-picker]').forEach((picker) => {
        const trigger = picker.querySelector('.booking-filter-trigger');
        const menu = picker.querySelector('.booking-filter-menu');
        const label = picker.querySelector('[data-booking-label]');
        const dot = picker.querySelector('[data-booking-dot]');

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = menu?.hidden ?? true;
            closePickers(picker);
            if (menu) menu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
            picker.classList.toggle('is-open', willOpen);
        });

        picker.querySelectorAll('.booking-filter-option').forEach((option) => {
            option.addEventListener('click', () => {
                const nextValue = option.dataset.value ?? '';
                const nextDot = option.dataset.dotClass || 'booking-dot--all';
                const text = option.querySelector('span:nth-child(2)')?.textContent?.trim() || 'All Statuses';

                if (statusInput) statusInput.value = nextValue;
                if (label) label.textContent = text;
                if (dot) dot.className = `booking-filter-dot ${nextDot}`;

                picker.querySelectorAll('.booking-filter-option').forEach((opt) => {
                    const selected = opt === option;
                    opt.classList.toggle('is-selected', selected);
                    opt.setAttribute('aria-selected', String(selected));
                });

                closePickers();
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
        if (!e.target.closest('[data-booking-picker]')) {
            closePickers();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePickers();
    });

    const flightSelector = document.getElementById('flightSelector');
    const seatSelector = document.getElementById('seatSelector');
    let activeController = null;

    const setSeatPlaceholder = (text, disabled = true) => {
        if (!seatSelector) return;
        seatSelector.replaceChildren();
        const option = document.createElement('option');
        option.value = '';
        option.textContent = text;
        seatSelector.appendChild(option);
        seatSelector.disabled = disabled;
    };

    const buildSeatsUrl = (flightId) => {
        const template = flightSelector?.dataset.seatsUrlTemplate || '/admin/flights/__ID__/seats-json';
        return template.replace('__ID__', encodeURIComponent(flightId));
    };

    const loadSeatsForFlight = async (flightId, selectedSeatId = '') => {
        if (!seatSelector) return;

        if (activeController) {
            activeController.abort();
            activeController = null;
        }

        if (!flightId) {
            setSeatPlaceholder('Select a flight first', true);
            return;
        }

        setSeatPlaceholder('Loading available seats...', true);
        activeController = new AbortController();

        try {
            const response = await fetch(buildSeatsUrl(flightId), {
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: activeController.signal,
            });

            const contentType = response.headers.get('content-type') || '';
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            if (!contentType.includes('application/json')) {
                throw new Error('Non-JSON response');
            }

            const payload = await response.json();
            const seats = Array.isArray(payload)
                ? payload
                : (Array.isArray(payload?.seats) ? payload.seats : []);

            seatSelector.replaceChildren();

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = seats.length === 0
                ? 'No available seats on this flight'
                : 'Choose an available seat';
            seatSelector.appendChild(defaultOption);

            if (seats.length === 0) {
                seatSelector.disabled = true;
                return;
            }

            const byRow = new Map();
            seats.forEach((seat) => {
                const rowKey = String(seat.row_number ?? seat.seat_number ?? 'Other');
                if (!byRow.has(rowKey)) byRow.set(rowKey, []);
                byRow.get(rowKey).push(seat);
            });

            byRow.forEach((rowSeats, rowKey) => {
                const group = document.createElement('optgroup');
                group.label = `Row ${rowKey}`;

                rowSeats.forEach((seat) => {
                    const option = document.createElement('option');
                    option.value = seat.id;
                    const cabin = seat.class ? ` · ${String(seat.class).toUpperCase()}` : '';
                    option.textContent = `${seat.seat_number}${cabin}`;
                    if (selectedSeatId !== '' && String(seat.id) === String(selectedSeatId)) {
                        option.selected = true;
                    }
                    group.appendChild(option);
                });

                seatSelector.appendChild(group);
            });

            seatSelector.disabled = false;
        } catch (error) {
            if (error?.name === 'AbortError') return;
            const reason = error instanceof Error ? error.message : 'Request failed';
            setSeatPlaceholder(`Unable to load seats (${reason})`, true);
            console.error('Seat polling failed:', error);
        } finally {
            activeController = null;
        }
    };

    flightSelector?.addEventListener('change', () => {
        loadSeatsForFlight(flightSelector.value);
    });

    const modalEl = document.getElementById('createReservationModal');
    modalEl?.addEventListener('shown.bs.modal', () => {
        if (flightSelector?.value && seatSelector?.disabled) {
            loadSeatsForFlight(flightSelector.value, seatSelector.dataset.selectedSeat || '');
        }
    });

    if (flightSelector?.value) {
        loadSeatsForFlight(flightSelector.value, seatSelector?.dataset.selectedSeat || '');
    }
})();
