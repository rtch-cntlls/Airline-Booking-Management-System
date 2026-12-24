(() => {
    const startInput = document.getElementById('rangeStartInput');
    const endInput = document.getElementById('rangeEndInput');
    const form = document.getElementById('rangeFilterForm');
    const trigger = document.getElementById('rangeTrigger');
    const popover = document.getElementById('rangePopover');
    const display = document.getElementById('rangeDisplay');
    const grid = document.getElementById('rangeDaysGrid');
    const monthLabel = document.getElementById('rangeMonthLabel');
    const hint = document.getElementById('rangeHint');
    const prevBtn = document.getElementById('prevMonthBtn');
    const nextBtn = document.getElementById('nextMonthBtn');
    const cancelBtn = document.getElementById('rangeCancelBtn');
    const root = document.getElementById('rangePickerRoot');
    const presets = Array.from(document.querySelectorAll('.range-preset-btn'));

    if (!startInput || !endInput || !form || !trigger || !popover || !grid) return;

    const parseYmd = (str) => {
        const [y, m, d] = (str || '').split('-').map(Number);
        if (!y || !m || !d) return null;
        return new Date(y, m - 1, d);
    };

    const toYmd = (date) => {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };

    const fmtShort = (date) => date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });

    let draftStart = parseYmd(startInput.value) || new Date();
    let draftEnd = parseYmd(endInput.value) || new Date();
    let pickingStart = true;
    let viewMonth = new Date(draftEnd.getFullYear(), draftEnd.getMonth(), 1);

    const syncPresetActive = () => {
        const s = parseYmd(startInput.value);
        const e = parseYmd(endInput.value);
        const today = toYmd(new Date());
        presets.forEach((btn) => {
            const days = Number(btn.dataset.days);
            const expectedStart = new Date();
            expectedStart.setDate(expectedStart.getDate() - days);
            const match = s && e && toYmd(e) === today && toYmd(s) === toYmd(expectedStart);
            btn.classList.toggle('active', Boolean(match));
        });
    };

    const syncDisplay = () => {
        const s = parseYmd(startInput.value);
        const e = parseYmd(endInput.value);
        display.textContent = (s && e) ? `${fmtShort(s)} — ${fmtShort(e)}` : 'Select date range';
        syncPresetActive();
    };

    const renderCalendar = () => {
        const year = viewMonth.getFullYear();
        const month = viewMonth.getMonth();
        monthLabel.textContent = viewMonth.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric',
        });

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const prevDays = new Date(year, month, 0).getDate();

        const sTime = draftStart
            ? new Date(draftStart.getFullYear(), draftStart.getMonth(), draftStart.getDate()).getTime()
            : null;
        const eTime = draftEnd
            ? new Date(draftEnd.getFullYear(), draftEnd.getMonth(), draftEnd.getDate()).getTime()
            : null;

        grid.innerHTML = '';

        for (let i = firstDay - 1; i >= 0; i--) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'range-day muted';
            btn.textContent = prevDays - i;
            btn.disabled = true;
            grid.appendChild(btn);
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const cellDate = new Date(year, month, d);
            const t = cellDate.getTime();
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'range-day';
            btn.textContent = d;

            if (sTime !== null && eTime !== null) {
                const minT = Math.min(sTime, eTime);
                const maxT = Math.max(sTime, eTime);
                if (t === minT) btn.classList.add('range-start');
                else if (t === maxT) btn.classList.add('range-end');
                else if (t > minT && t < maxT) btn.classList.add('in-range');
            }

            btn.addEventListener('click', () => {
                if (pickingStart) {
                    draftStart = cellDate;
                    draftEnd = cellDate;
                    pickingStart = false;
                    hint.textContent = `${fmtShort(draftStart)} → pick end`;
                } else {
                    if (cellDate < draftStart) {
                        draftEnd = draftStart;
                        draftStart = cellDate;
                    } else {
                        draftEnd = cellDate;
                    }
                    pickingStart = true;
                    hint.textContent = `${fmtShort(draftStart)} — ${fmtShort(draftEnd)}`;
                }
                renderCalendar();
            });

            grid.appendChild(btn);
        }

        const remaining = (7 - (grid.children.length % 7)) % 7;
        for (let i = 1; i <= remaining; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'range-day muted';
            btn.textContent = i;
            btn.disabled = true;
            grid.appendChild(btn);
        }

        if (draftStart && draftEnd) {
            hint.textContent = `${fmtShort(draftStart)} — ${fmtShort(draftEnd)}`;
        }
    };

    const setPopoverOpen = (open) => {
        popover.hidden = !open;
        trigger.setAttribute('aria-expanded', String(open));
        if (open) {
            draftStart = parseYmd(startInput.value) || new Date();
            draftEnd = parseYmd(endInput.value) || new Date();
            pickingStart = true;
            viewMonth = new Date(draftEnd.getFullYear(), draftEnd.getMonth(), 1);
            renderCalendar();
        }
    };

    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        setPopoverOpen(popover.hidden);
    });

    prevBtn?.addEventListener('click', () => {
        viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() - 1, 1);
        renderCalendar();
    });

    nextBtn?.addEventListener('click', () => {
        viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() + 1, 1);
        renderCalendar();
    });

    cancelBtn?.addEventListener('click', () => setPopoverOpen(false));

    form.addEventListener('submit', () => {
        if (draftStart && draftEnd) {
            startInput.value = toYmd(draftStart);
            endInput.value = toYmd(draftEnd);
        }
    });

    presets.forEach((btn) => {
        btn.addEventListener('click', () => {
            const days = Number(btn.dataset.days);
            const end = new Date();
            const start = new Date();
            start.setDate(end.getDate() - days);
            startInput.value = toYmd(start);
            endInput.value = toYmd(end);
            syncDisplay();
            form.submit();
        });
    });

    document.addEventListener('click', (e) => {
        if (!root?.contains(e.target)) {
            setPopoverOpen(false);
        }
    });

    syncDisplay();
})();
