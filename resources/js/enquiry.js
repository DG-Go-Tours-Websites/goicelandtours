/*
 * Enquiry forms and quiz (Alpine). One handler serves every form so behaviour is identical.
 * Loaded on every page; reCAPTCHA itself is only fetched when a form is present (see enquiry-form component).
 */
/** Fetch Google's script once, and only when a form is actually on the page (or the modal is opened). */
function ensureRecaptcha() {
    if (document.getElementById('recaptcha-api')) return;
    const s = document.createElement('script');
    s.id = 'recaptcha-api';
    s.src = 'https://www.google.com/recaptcha/api.js?onload=recaptchaReady&render=explicit';
    s.async = true;
    s.defer = true;
    document.head.appendChild(s);
}

export default function enquiryForm(config = {}) {
    return {
        // Quiz state (steps are rendered by the server as JSON; empty for plain forms)
        steps: config.steps || [],
        step: 0,
        answers: {},
        // Form state
        formName: config.formName || 'contact',
        sending: false,
        done: false,
        errors: {},
        message: '',
        widgetId: null,

        get isQuiz() { return this.steps.length > 0; },
        get onFinalStep() { return !this.isQuiz || this.step >= this.steps.length; },

        init() {
            // Google's reCAPTCHA script is ~190 KB, so it is fetched on first interaction with a form
            // (or straight away for the modal, which only exists once someone asked for it).
            if (config.eager) {
                ensureRecaptcha();
            } else {
                ['focusin', 'pointerdown', 'touchstart'].forEach((ev) =>
                    this.$el.addEventListener(ev, ensureRecaptcha, { once: true, passive: true }));
            }
            // Render this form's reCAPTCHA widget (explicit rendering supports several widgets per page).
            const mount = () => {
                const el = this.$refs.captcha;
                if (!el || this.widgetId !== null || !window.grecaptcha || !window.grecaptcha.render) return false;
                this.widgetId = window.grecaptcha.render(el, { sitekey: el.dataset.sitekey });
                return true;
            };
            if (!mount()) {
                window.__recaptchaQueue = window.__recaptchaQueue || [];
                window.__recaptchaQueue.push(mount);
            }
        },

        pick(stepKey, value) {
            this.answers[stepKey] = value;
            this.next();
        },
        // Dropdown questions move on as soon as an answer is chosen. Arrow-keying through a closed
        // dropdown also fires "change", so keyboard users confirm with Enter or Tab instead.
        keyed: false,
        choose(stepKey, value) {
            if (value && !this.keyed) this.pick(stepKey, value);
        },
        next() { if (this.step < this.steps.length) this.step++; },

        async submit(event) {
            this.errors = {};
            this.message = '';
            const form = event.target;
            // Browser-side checks mirror the server rules (the server is the real gatekeeper).
            if (!form.consent.checked) {
                this.errors.consent = ['Please tick the box to agree before sending your enquiry.'];
                return;
            }
            if (this.widgetId === null || !window.grecaptcha || !window.grecaptcha.getResponse(this.widgetId)) {
                this.errors['g-recaptcha-response'] = ['Please tick "I\'m not a robot".'];
                return;
            }
            this.sending = true;
            try {
                const data = new FormData(form);
                data.set('g-recaptcha-response', window.grecaptcha.getResponse(this.widgetId));
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: data,
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const json = await res.json().catch(() => ({}));
                if (res.ok && json.ok) {
                    this.done = true;
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({ event: 'enquiry_submit', form_name: data.get('form_name') || this.formName });
                    setTimeout(() => { window.location.href = json.redirect; }, 700);
                    return;
                }
                if (res.status === 422) {
                    this.errors = json.errors || {};
                    this.message = 'Please check the highlighted fields.';
                } else if (res.status === 429) {
                    this.message = 'Too many attempts. Please wait a minute and try again.';
                } else {
                    this.message = 'Something went wrong. Please try again or call us.';
                }
                window.grecaptcha.reset(this.widgetId);
            } catch (e) {
                this.message = 'Network problem. Please try again or call us.';
            } finally {
                this.sending = false;
            }
        },
    };
}

// Called by Google's script (onload=recaptchaReady) once it has loaded.
window.recaptchaReady = () => {
    (window.__recaptchaQueue || []).forEach((fn) => fn());
    window.__recaptchaQueue = [];
};
