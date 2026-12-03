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
import '@fontsource/lexend-deca/latin-300.css';
import '@fontsource/lexend-deca/latin-500.css';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import enquiryForm from './enquiry';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.data('enquiryForm', enquiryForm);

// Package carousel: moves one card at a time, loops, advances every 5s until the visitor interacts with it.
Alpine.data('carousel', (count) => ({
    page: 0,
    hover: false,
    stopped: false,
    visible: false,
    timer: null,
    settle: null,
    dragging: false,
    init() {
        this.$nextTick(() => this.draggable(this.$refs.track));
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
        new IntersectionObserver((entries) => { this.visible = entries[0].isIntersecting; }).observe(this.$el);
        this.timer = setInterval(() => { if (this.visible && !this.hover && !this.stopped && !document.hidden) this.move(1); }, 5000);
    },
    stop() { this.stopped = true; clearInterval(this.timer); },
    // Drag with the mouse (touch screens already swipe natively). Loops in both directions, like the arrows.
    draggable(track) {
        if (!track) return;
        let startX = 0, startScroll = 0, moved = 0, down = false, restore = null;
        track.classList.add('drag-track');
        track.addEventListener('dragstart', (e) => e.preventDefault()); // no ghost image of links and pictures
        track.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse' || e.button !== 0 || !this.scrollable()) return;
            down = true; moved = 0; startX = e.clientX; startScroll = track.scrollLeft;
            e.preventDefault(); // no text selection while dragging
        });
        track.addEventListener('pointermove', (e) => {
            if (!down) return;
            const dx = e.clientX - startX;
            if (!this.dragging) {
                if (Math.abs(dx) < 5) return; // still a click
                this.dragging = true; this.stop(); clearTimeout(restore);
                track.setPointerCapture(e.pointerId);
                track.classList.add('is-dragging');
            }
            moved = dx;
            let x = startScroll - dx;
            if (!this.narrow()) {
                const loop = this.left(count);
                if (x < 0) { x += loop; startScroll += loop; }
                if (x > loop) { x -= loop; startScroll -= loop; }
            }
            track.scrollLeft = x;
        });
        const release = () => {
            down = false;
            if (!this.dragging) return;
            this.dragging = false;
            // Settle on a card: a drag of 40px or more always moves on at least one.
            const exact = track.scrollLeft / this.left(1);
            const i = Math.abs(moved) < 40 ? Math.round(exact) : (moved < 0 ? Math.ceil(exact) : Math.floor(exact));
            this.scrollTo(i);
            restore = setTimeout(() => track.classList.remove('is-dragging'), 500);
        };
        track.addEventListener('pointerup', release);
        track.addEventListener('pointercancel', release);
        track.addEventListener('pointerleave', () => { if (!this.dragging) down = false; });
        // A drag that ends on a link or button must not open it.
        track.addEventListener('click', (e) => { if (Math.abs(moved) >= 5) { e.preventDefault(); e.stopPropagation(); } moved = 0; }, true);
    },
    // Phones can show more cards than the wide-screen carousel (and no loop copies), so only visible ones count.
    narrow() { return this.$refs.track.querySelector(':scope > [inert]')?.getClientRects().length === 0; },
    items() { return [...this.$refs.track.children].filter((c) => c.getClientRects().length); },
    left(i) { const c = this.items(); return c.length ? c[Math.min(i, c.length - 1)].offsetLeft - c[0].offsetLeft : 0; },
    scrollable() { const t = this.$refs.track; return t.scrollWidth > t.clientWidth + 1 && this.left(1) > 0; },
    index() { return Math.round(this.$refs.track.scrollLeft / this.left(1)); },
    scrollTo(i, behavior = 'smooth') { this.$refs.track.scrollTo({ left: this.left(i), behavior }); },
    go(i) { this.scrollTo(i); },
    move(step) {
        if (!this.scrollable()) return; // everything already fits: nothing to slide
        let i = this.index();
        if (this.narrow()) { // no copies here: wrap round at either end
            const n = this.items().length;
            this.scrollTo((i + step + n) % n);
            return;
        }
        // Going back from the first card: jump to its copy at the end, then slide.
        if (step < 0 && i === 0) { i = count; this.scrollTo(i, 'instant'); }
        if (step > 0 && i >= count) { i -= count; this.scrollTo(i, 'instant'); }
        requestAnimationFrame(() => this.scrollTo(i + step));
    },
    sync() {
        const narrow = this.narrow();
        this.page = narrow ? this.index() : this.index() % count;
        clearTimeout(this.settle);
        if (this.dragging || narrow) return;
        this.settle = setTimeout(() => { if (this.index() >= count) this.scrollTo(this.index() - count, 'instant'); }, 200);
    },
}));

// Entrance effect: elements marked data-reveal fade up when first seen. Cards inside a [data-reveal-group]
// (a carousel) appear together, so the ones waiting off to the side are not left blank.
function reveal() {
    const items = [...document.querySelectorAll('[data-reveal]')];
    if (!items.length) return;
    const show = (el) => {
        el.style.setProperty('--reveal-delay', `${el.dataset.reveal || 0}ms`);
        el.classList.add('is-revealed');
    };
    if (!('IntersectionObserver' in window)) return items.forEach(show);
    const watched = new Map();
    items.forEach((el) => {
        const target = el.closest('[data-reveal-group]') || el;
        watched.set(target, [...(watched.get(target) || []), el]);
    });
    const io = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        io.unobserve(entry.target);
        watched.get(entry.target).forEach(show);
    }));
    watched.forEach((_, target) => io.observe(target));
}
reveal();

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
                const p = Math.min((now - t0) / 2000, 1); // two seconds, as on the reference
                this.shown = Math.round(target * p);
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
        io.observe(this.$el);
    },
}));
// Bars under a swipeable row on phones (<div x-data x-dots class="m-swipe">). An expression selects the items.
Alpine.directive('dots', (el, { expression }) => {
    const items = [...el.querySelectorAll(expression || ':scope > *')];
    if (items.length < 2) return;
    const bar = document.createElement('div');
    bar.className = 'm-dots';
    const left = (i) => items[i].offsetLeft - items[0].offsetLeft;
    const buttons = items.map((item, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', `Show item ${i + 1}`);
        b.setAttribute('aria-current', i === 0);
        b.addEventListener('click', () => el.scrollTo({ left: left(i), behavior: 'smooth' }));
        bar.appendChild(b);
        return b;
    });
    el.addEventListener('scroll', () => {
        let current = 0;
        items.forEach((_, i) => { if (Math.abs(left(i) - el.scrollLeft) < Math.abs(left(current) - el.scrollLeft)) current = i; });
        if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 4) current = items.length - 1;
        buttons.forEach((b, i) => b.setAttribute('aria-current', i === current));
    }, { passive: true });
    el.after(bar);
});

// Travel guide articles on phones: each section folds under its heading, the first one open (as on the reference).
Alpine.directive('phone-sections', (el) => {
    if (!window.matchMedia('(max-width: 767px)').matches) return;
    [...el.querySelectorAll(':scope > h2:not([data-title])')].forEach((heading, i) => {
        const panel = document.createElement('div');
        panel.className = 'space-y-4 border-x border-b border-gray-300 p-3';
        while (heading.nextSibling && !(heading.nextSibling.nodeType === 1 && heading.nextSibling.matches('h2, [data-after]'))) panel.appendChild(heading.nextSibling);
        heading.after(panel);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'flex w-full gap-2 text-left';
        const sign = document.createElement('span');
        sign.setAttribute('aria-hidden', 'true');
        const label = document.createElement('span');
        label.append(...heading.childNodes);
        button.append(sign, label);
        heading.append(button);
        heading.classList.add('!mt-3', 'border', 'border-gray-300', 'p-3', '!text-[22px]');
        const show = (open) => { panel.hidden = !open; sign.textContent = open ? '−' : '+'; button.setAttribute('aria-expanded', open); };
        button.addEventListener('click', () => show(panel.hidden));
        show(i === 0);
    });
});

Alpine.start();
