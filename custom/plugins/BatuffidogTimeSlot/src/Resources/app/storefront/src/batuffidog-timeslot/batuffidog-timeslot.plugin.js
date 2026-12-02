import Plugin from 'src/plugin-system/plugin.class';

export default class BatuffidogTimeSlotPlugin extends Plugin {
    init() {
        const dateButtons = Array.from(this.el.querySelectorAll('[data-date-iso]'));
        const timeButtons = Array.from(this.el.querySelectorAll('[data-slot-time]'));
        const summary = this.el.querySelector('[data-slot-summary="true"]');

        if (!dateButtons.length || !timeButtons.length || !summary) {
            return;
        }

        let selectedDate = dateButtons[0];
        let selectedTime = null;

        const updateSummary = () => {
            if (!selectedDate || !selectedTime) {
                return;
            }
            const dateLabel = selectedDate.getAttribute('data-date-label');
            const timeLabel = selectedTime.getAttribute('data-slot-time');
            summary.classList.remove('d-none');
            summary.textContent = 'Slot Self Wash selezionato: ' + dateLabel + ' alle ' + timeLabel;
        };

        dateButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                dateButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                selectedDate = btn;
                updateSummary();
            });
        });

        timeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                timeButtons.forEach((b) => {
                    b.classList.remove('active', 'btn-primary');
                    b.classList.add('btn-outline-secondary');
                });
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('active', 'btn-primary');
                selectedTime = btn;
                updateSummary();
            });
        });
    }
}
