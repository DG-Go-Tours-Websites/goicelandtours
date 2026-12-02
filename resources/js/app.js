// Self-hosted fonts (no third-party request, font-display: swap is the Fontsource default).
import '@fontsource/roboto/400.css';
import '@fontsource/roboto/500.css';
import '@fontsource/roboto/700.css';
import '@fontsource/roboto-slab/400.css';
import '@fontsource/inter-tight/600.css';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import enquiryForm from './enquiry';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.data('enquiryForm', enquiryForm);
Alpine.start();
