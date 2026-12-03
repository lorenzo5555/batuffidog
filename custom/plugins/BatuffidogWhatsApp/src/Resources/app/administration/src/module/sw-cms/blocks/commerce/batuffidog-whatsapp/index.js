import './component';
import './preview';

Shopware.Service('cmsService').registerCmsBlock({
name: 'batuffidog-whatsapp',
label: 'Prenota su WhatsApp',
category: 'commerce',
component: 'sw-cms-block-batuffidog-whatsapp',
previewComponent: 'sw-cms-preview-batuffidog-whatsapp',
defaultConfig: {
    marginBottom: '20px',
    marginTop: '20px',
    marginLeft: '20px',
    marginRight: '20px',
    sizingMode: 'boxed'
},
slots: {}
});