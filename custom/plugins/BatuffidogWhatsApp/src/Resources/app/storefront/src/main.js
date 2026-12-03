import BatuffidogWhatsAppPlugin from './batuffidog-whatsapp/batuffidog-whatsapp.plugin';

const PluginManager = window.PluginManager;
PluginManager.register('BatuffidogWhatsApp', BatuffidogWhatsAppPlugin, '[data-batuffidog-whatsapp]');
