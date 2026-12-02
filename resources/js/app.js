// Self-hosted fonts (no third-party request, font-display: swap is the Fontsource default).
import '@fontsource/inter/latin-300.css';
import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/inter/latin-700.css';
import '@fontsource/inter/latin-800.css';
import '@fontsource/inter/latin-900.css';
import '@fontsource/inter-tight/latin-300.css';
import '@fontsource/inter-tight/latin-400.css';
import '@fontsource/inter-tight/latin-500.css';
import '@fontsource/montserrat/latin-400.css';
import '@fontsource/montserrat/latin-600.css';
import '@fontsource/poppins/latin-400.css';
import '@fontsource/poppins/latin-600.css';
import '@fontsource/roboto/latin-400.css';
import '@fontsource/roboto/latin-500.css';
import '@fontsource/roboto/latin-600.css';
import '@fontsource/roboto/latin-700.css';
import '@fontsource/roboto-slab/latin-400.css';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import enquiryForm from './enquiry';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.data('enquiryForm', enquiryForm);

// Package carousel: moves one card at a time, loops, advances every 5s until the visitor interacts with it.
Alpine.data('carousel', (count) => ({
    page: 0,
    hover: false,
    stopped: false,
    visible: false,
    timer: null,
    settle: null,
    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
        new IntersectionObserver((entries) => { this.visible = entries[0].isIntersecting; }).observe(this.$el);
        this.timer = setInterval(() => { if (this.visible && !this.hover && !this.stopped && !document.hidden) this.move(1); }, 5000);
    },
    stop() { this.stopped = true; clearInterval(this.timer); },
    left(i) { const c = this.$refs.track.children; return c[i].offsetLeft - c[0].offsetLeft; },
    index() { return Math.round(this.$refs.track.scrollLeft / this.left(1)); },
    scrollTo(i, behavior = 'smooth') { this.$refs.track.scrollTo({ left: this.left(i), behavior }); },
    go(i) { this.scrollTo(i); },
    move(step) {
        let i = this.index();
        // Going back from the first card: jump to its copy at the end, then slide.
        if (step < 0 && i === 0) { i = count; this.scrollTo(i, 'instant'); }
        if (step > 0 && i >= count) { i -= count; this.scrollTo(i, 'instant'); }
        requestAnimationFrame(() => this.scrollTo(i + step));
    },
    sync() {
        this.page = this.index() % count;
        clearTimeout(this.settle);
        this.settle = setTimeout(() => { if (this.index() >= count) this.scrollTo(this.index() - count, 'instant'); }, 200);
    },
}));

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
