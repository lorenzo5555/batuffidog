import Plugin from 'src/plugin-system/plugin.class';

export default class BatuffidogWhatsAppPlugin extends Plugin {
init() {
    const btn = this.el.querySelector('[data-wa-open-button="true"]');
    if (!btn) {
        return;
    }

    btn.addEventListener('click', () => {
        const phone = String(this.options.waPhone || '').replace(/\D+/g, '');
        const message = String(this.options.waDefaultMessage || 'Ciao Batuffidog, vorrei prenotare.');
        const encodedText = encodeURIComponent(message);
        const url = phone
            ? 'https://wa.me/' + phone + '?text=' + encodedText
            : 'https://wa.me/?text=' + encodedText;

        window.open(url, '_blank', 'noopener,noreferrer');
    });
}
}