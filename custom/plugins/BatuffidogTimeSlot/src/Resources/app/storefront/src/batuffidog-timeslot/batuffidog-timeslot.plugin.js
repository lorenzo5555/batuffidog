import Plugin from 'src/plugin-system/plugin.class';

export default class BatuffidogTimeSlotPlugin extends Plugin {
init() {
    const dateButtons = Array.from(this.el.querySelectorAll('[data-date-iso]'));
    const timeButtons = Array.from(this.el.querySelectorAll('[data-slot-time]'));
    const summary = this.el.querySelector('[data-slot-summary="true"]');
    const bookBtn = this.el.querySelector('[data-slot-book="true"]');
    const bookedMsg = this.el.querySelector('[data-slot-booked-msg="true"]');
    const qrBox = this.el.querySelector('[data-slot-qr-box="true"]');
    const qrCodeEl = this.el.querySelector('[data-slot-qr-code="true"]');
    const qrPayloadEl = this.el.querySelector('[data-slot-qr-payload="true"]');

    if (!dateButtons.length || !timeButtons.length || !summary) {
        return;
    }

    let selectedDate = dateButtons[0];
    let selectedTime = null;

    const setActiveButton = (buttons, activeBtn) => {
        buttons.forEach((btn) => {
            const isSelected = btn === activeBtn;
            btn.classList.toggle('active', isSelected);
            btn.classList.toggle('btn-primary', isSelected);
            btn.classList.toggle('text-white', isSelected);
            btn.classList.toggle('btn-outline-primary', !isSelected);
        });
    };

    const updateSummary = () => {
        if (!selectedDate || !selectedTime) {
            return;
        }
        const dateLabel = selectedDate.getAttribute('data-date-label');
        const timeLabel = selectedTime.getAttribute('data-slot-time');
        summary.classList.remove('d-none');
        summary.textContent = 'Slot Self Wash selezionato: ' + dateLabel + ' alle ' + timeLabel;
        if (bookedMsg) {
            bookedMsg.classList.add('d-none');
        }
    };

    setActiveButton(dateButtons, selectedDate);

    dateButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedDate = btn;
            setActiveButton(dateButtons, selectedDate);
            updateSummary();
        });
    });

    timeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedTime = btn;
            setActiveButton(timeButtons, selectedTime);
            updateSummary();
        });
    });

    if (bookBtn && bookedMsg) {
        bookBtn.addEventListener('click', () => {
            if (!selectedDate || !selectedTime) {
                bookedMsg.classList.remove('d-none', 'text-success');
                bookedMsg.classList.add('text-danger');
                bookedMsg.textContent = 'Seleziona prima un orario.';
                return;
            }

            const bookingPayload = {
                code: 'SW-' + Date.now().toString(36).toUpperCase(),
                dateIso: selectedDate.getAttribute('data-date-iso'),
                dateLabel: selectedDate.getAttribute('data-date-label'),
                time: selectedTime.getAttribute('data-slot-time'),
                stationsCount: Number(this.el.getAttribute('data-stations-count') || 1)
            };

            bookedMsg.classList.remove('d-none', 'text-danger');
            bookedMsg.classList.add('text-success');
            bookedMsg.textContent = 'Prenotazione registrata per ' + bookingPayload.dateLabel + ' alle ' + bookingPayload.time + '.';

            if (qrBox && qrCodeEl && qrPayloadEl) {
                qrBox.classList.remove('d-none');
                qrCodeEl.textContent = 'Codice: ' + bookingPayload.code;
                qrPayloadEl.textContent = JSON.stringify(bookingPayload);
            }

            // Punto di aggancio futuro per collegare generazione QR reale e apertura porta da Shopware
            if (typeof window.batuffidogOnSlotBooked === 'function') {
                window.batuffidogOnSlotBooked(bookingPayload);
            }

            this.el.dispatchEvent(new CustomEvent('batuffidog:slot-booked', {
                detail: bookingPayload,
                bubbles: true
            }));
        });
    }
}
}
