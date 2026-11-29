import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import fileCollector from './alpine/fileCollector';
import ticketFilter from './alpine/ticketFilter';
import attentionTicket from './alpine/attentionTicket';
import velocityChart from './alpine/velocityChart';
import ticketEditor from './alpine/ticketEditor';
import ticketLightbox from './alpine/ticketLightbox';
import appLayout from './alpine/appLayout';
import confirmModal from './alpine/confirmModal';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.data('fileCollector', fileCollector);
Alpine.data('ticketFilter', ticketFilter);
Alpine.data('attentionTicket', attentionTicket);
Alpine.data('velocityChart', velocityChart);
Alpine.data('ticketEditor', ticketEditor);
Alpine.data('ticketLightbox', ticketLightbox);
Alpine.data('appLayout', appLayout);
Alpine.data('confirmModal', confirmModal);

Alpine.start();
