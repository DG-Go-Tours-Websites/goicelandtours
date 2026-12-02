// Self-hosted fonts (no third-party request, font-display: swap is the Fontsource default).
import '@fontsource/roboto/latin-400.css';
import '@fontsource/roboto/latin-500.css';
import '@fontsource/roboto/latin-700.css';
import '@fontsource/roboto-slab/latin-400.css';
import '@fontsource/inter-tight/latin-300.css';
import '@fontsource/inter-tight/latin-400.css';
import '@fontsource/inter-tight/latin-600.css';
import '@fontsource/inter-tight/latin-700.css';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import enquiryForm from './enquiry';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.data('enquiryForm', enquiryForm);

// Animated counter: the server renders the final number (works without JS); JS counts up when it scrolls into view.
Alpine.data('countUp', (target) => ({
    shown: target,
    start() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
        this.shown = 0;
        const io = new IntersectionObserver((entries) => {
            if (!entries[0].isIntersecting) return;
            io.disconnect();
            const t0 = performance.now();
            const step = (now) => {
                const p = Math.min((now - t0) / 1200, 1);
                this.shown = Math.round(target * p);
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
        io.observe(this.$el);
    },
}));
Alpine.start();
