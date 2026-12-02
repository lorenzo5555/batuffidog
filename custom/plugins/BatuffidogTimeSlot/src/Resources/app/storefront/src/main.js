import BatuffidogTimeSlotPlugin from './batuffidog-timeslot/batuffidog-timeslot.plugin';

const PluginManager = window.PluginManager;
PluginManager.register('BatuffidogTimeSlot', BatuffidogTimeSlotPlugin, '[data-batuffidog-timeslot]');
