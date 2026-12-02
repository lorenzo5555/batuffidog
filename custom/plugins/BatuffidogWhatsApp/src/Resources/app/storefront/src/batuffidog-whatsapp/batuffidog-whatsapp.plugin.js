import Plugin from 'src/plugin-system/plugin.class';

export default class BatuffidogWhatsAppPlugin extends Plugin {
    init() {
        const form = this.el.querySelector('[data-wa-booking-form="true"]');
        if (!form) {
            return;
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const phone = (this.options.waPhone || '').replace(/\D+/g, '');
            const owner = form.querySelector('[name="ownerName"]')?.value.trim() || '';
            const dog = form.querySelector('[name="dogInfo"]')?.value.trim() || '';
            const service = form.querySelector('[name="service"]')?.value.trim() || '';
            const slot = form.querySelector('[name="preferredSlot"]')?.value.trim() || '';
            const intro = this.options.waDefaultMessage || 'Ciao Batuffidog, vorrei prenotare una toelettatura.';

            const lines = [
                intro,
                owner ? 'Cliente: ' + owner : '',
                dog ? 'Cane: ' + dog : '',
                service ? 'Servizio: ' + service : '',
                slot ? 'Preferenza data/ora: ' + slot : ''
            ].filter(Boolean);

            const text = encodeURIComponent(lines.join('\n'));
            const url = phone
                ? 'https://wa.me/' + phone + '?text=' + text
                : 'https://wa.me/?text=' + text;

            window.open(url, '_blank', 'noopener,noreferrer');
        });
    }
}
