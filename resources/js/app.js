import Alpine from 'alpinejs';
import 'flowbite';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';

window.Alpine = Alpine;
window.Chart = Chart;
window.FullCalendarKit = { Calendar, dayGridPlugin, timeGridPlugin, listPlugin };
Alpine.start();

document.addEventListener('DOMContentLoaded', () => createIcons({ icons }));