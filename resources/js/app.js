// Self-hosted fonts (no third-party request, font-display: swap is the Fontsource default).
import '@fontsource/roboto/latin-400.css';
import '@fontsource/roboto/latin-500.css';
import '@fontsource/roboto/latin-700.css';
import '@fontsource/roboto-slab/latin-400.css';
import '@fontsource/inter-tight/latin-600.css';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import enquiryForm from './enquiry';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.data('enquiryForm', enquiryForm);
Alpine.start();
