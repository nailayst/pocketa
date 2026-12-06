
import './bootstrap';

import Alpine from 'alpinejs';

import {
    initializeDashboardCharts
} from './dashboard-charts';

window.Alpine = Alpine;

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeDashboardCharts
    );
} else {
    initializeDashboardCharts();
}
