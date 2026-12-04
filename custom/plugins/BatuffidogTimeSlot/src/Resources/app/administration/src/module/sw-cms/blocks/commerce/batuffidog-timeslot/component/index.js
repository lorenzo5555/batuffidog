import template from './sw-cms-block-batuffidog-timeslot.html.twig';

Shopware.Component.register('sw-cms-block-batuffidog-timeslot', {
template,

data() {
    return {
        selectedAdminDate: 'gio 03/12',
        selectedAdminTime: null,
        adminBookedMessage: '',
        adminDates: [
            'gio 03/12',
            'ven 04/12',
            'sab 05/12',
            'dom 06/12',
            'lun 07/12',
            'mar 08/12',
            'mer 09/12',
            'gio 10/12',
            'ven 11/12'
        ],
        adminTimes: [
            '09:00',
            '10:00',
            '11:00',
            '12:00',
            '13:00',
            '14:00',
            '15:00',
            '16:00',
            '17:00',
            '18:00',
            '19:00',
            '20:00'
        ]
    };
},

methods: {
    selectAdminDate(day) {
        this.selectedAdminDate = day;
        this.adminBookedMessage = '';
    },

    selectAdminTime(slot) {
        this.selectedAdminTime = slot;
        this.adminBookedMessage = '';
    },

    confirmAdminBooking() {
        if (!this.selectedAdminDate || !this.selectedAdminTime) {
            this.adminBookedMessage = 'Seleziona prima un orario.';
            return;
        }
        this.adminBookedMessage = `Selezionato: ${this.selectedAdminDate} alle ${this.selectedAdminTime}`;
    }
}
});
