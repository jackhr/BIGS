/*
 * Bigs Car Rental: the public site's script (plain JavaScript, no libraries).
 *   - the header shrinks and the masthead photo blurs as the page scrolls (wide screens only)
 *   - the mobile menu
 *   - the vehicle type filter above the rental fleet (home page)
 *   - the taxi and VIP request forms: checked here, sent as JSON to /api/taxi or /api/vip, with hCaptcha
 */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

    // ---------------------------------------------------------------------------------------------------
    // Header and masthead on scroll (as the old site did: from 20px the header turns white; from 50px the
    // photo blurs, up to 5px at 300px).

    function initScroll() {
        const header = $('header');
        const background = $('.masthead .background');
        if (!header) return;
        let ticking = false;
        const update = () => {
            ticking = false;
            const wide = window.innerWidth > 680;
            const top = window.scrollY;
            header.classList.toggle('scroll', wide && top > 20);
            if (background) {
                const blur = wide && top > 50 ? Math.min((top - 50) / 50, 5) : 0;
                background.style.filter = blur > 0 ? `blur(${blur}px)` : '';
            }
        };
        const request = () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        };
        window.addEventListener('scroll', request, { passive: true });
        window.addEventListener('resize', request);
        update();
    }

    // ---------------------------------------------------------------------------------------------------
    // Mobile menu

    function initMenu() {
        const button = $('#mobile-menu');
        const nav = $('#site-nav');
        const overlay = $('#nav-overlay');
        if (!button || !nav) return;
        const set = (open) => {
            nav.classList.toggle('showing', open);
            document.body.classList.toggle('nav-open', open);
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        button.addEventListener('click', () => set(!nav.classList.contains('showing')));
        if (overlay) overlay.addEventListener('click', () => set(false));
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') set(false); });
    }

    // ---------------------------------------------------------------------------------------------------
    // Rental fleet: show one vehicle type (tabs on wide screens, a select on small ones).

    function initFleetFilter() {
        const cars = $$('.vehicle-select-car[data-type]');
        const tabs = $$('nav.vehicle-select a[data-type]');
        const select = $('select.vehicle-select');
        if (!cars.length || (!tabs.length && !select)) return;
        const show = (type) => {
            cars.forEach((car) => { car.hidden = type !== 'all' && car.dataset.type !== type; });
            tabs.forEach((tab) => {
                const on = tab.dataset.type === type;
                tab.classList.toggle('current', on);
                tab.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            if (select) select.value = type;
        };
        tabs.forEach((tab) => tab.addEventListener('click', (event) => {
            event.preventDefault();
            show(tab.dataset.type);
        }));
        if (select) {
            select.addEventListener('change', () => show(select.value));
            if (select.value !== 'all') show(select.value);   // the browser kept a choice from before
        }
    }

    // ---------------------------------------------------------------------------------------------------
    // Taxi and VIP request forms

    // hCaptcha (only when the site has keys) calls these by name. The submit button waits for the check.
    window.captchaDone = () => $$('form[data-request-form] button[type="submit"]').forEach((b) => { b.disabled = false; });
    window.captchaExpired = () => $$('form[data-request-form] button[type="submit"]').forEach((b) => { b.disabled = true; });

    const pad = (n) => String(n).padStart(2, '0');
    const isoDate = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

    /** The first problem with the form, as [field, message], or null. The server checks the same again. */
    function problem(form) {
        const field = (name) => form.elements[name];
        const value = (name) => (field(name)?.value || '').trim();
        if (value('name').length < 2) return [field('name'), 'Enter your name.'];
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value('email'))) return [field('email'), 'Enter a valid email.'];
        if (value('phone') !== '' && !/^[0-9+\s().-]{7,30}$/.test(value('phone'))) return [field('phone'), 'Enter a valid phone number, or leave it empty.'];
        if (value('from').length < 2) return [field('from'), 'Enter a location for pick up.'];
        if (value('to').length < 2) return [field('to'), 'Enter a destination.'];
        const date = value('date');
        if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) return [field('date'), 'Choose a date.'];
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const limit = new Date();
        limit.setFullYear(limit.getFullYear() + 1);
        if (date < isoDate(tomorrow)) return [field('date'), 'The earliest online booking is tomorrow. Call us to book for today.'];
        if (date > isoDate(limit)) return [field('date'), 'Choose a date within the next year.'];
        if (!/^\d{2}:\d{2}/.test(value('time'))) return [field('time'), 'Choose a time.'];
        const passengers = Number(value('passengers'));
        if (!Number.isInteger(passengers) || passengers < 1 || passengers > 99) return [field('passengers'), 'Enter a number of passengers between 1 and 99.'];
        return null;
    }

    function status(form, html, className) {
        const box = $('.form-status', form);
        box.className = 'form-status' + (className ? ' ' + className : '');
        box.innerHTML = html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function initRequestForms() {
        $$('form[data-request-form]').forEach((form) => {
            const button = $('button[type="submit"]', form);
            const label = form.dataset.label || 'Request';
            let sentTimer = null;   // clears the thank-you (and the form again) 5 seconds after a request is sent
            const clearSent = () => {
                clearTimeout(sentTimer);
                sentTimer = null;
                if ($('.form-status', form).classList.contains('is-sent')) status(form, '');
            };
            $$('input, textarea', form).forEach((input) => input.addEventListener('input', () => input.classList.remove('fail')));

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearSent();
                $$('.fail', form).forEach((el) => el.classList.remove('fail'));
                const found = problem(form);
                if (found) {
                    const [field, message] = found;
                    if (field) {
                        field.classList.add('fail');
                        field.focus();
                    }
                    status(form, `<h4 class="red">${escapeHtml(message)}</h4>`);
                    return;
                }
                const captchaOn = Boolean($('.h-captcha', form));
                const token = $('[name="h-captcha-response"]', form)?.value || '';
                if (captchaOn && !token) {
                    status(form, '<h4 class="red">Please complete the captcha check first.</h4>');
                    return;
                }
                const data = {};
                $$('input, textarea', form).forEach((input) => {
                    if (input.name && input.name !== 'h-captcha-response' && input.name !== 'g-recaptcha-response') data[input.name] = input.value;
                });
                data.captchaToken = token;

                button.disabled = true;
                status(form, 'Sending…', 'is-busy');
                let answer = null;
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                        body: JSON.stringify(data),
                        credentials: 'same-origin',
                    });
                    answer = await response.json().catch(() => null);
                } catch (error) {
                    answer = null;
                }
                if (answer && answer.success) {
                    // Sent: empty the form and make it ready for another request straight away. The thank-you
                    // goes after 5 seconds, or as soon as the visitor starts on the next request. The form is
                    // emptied again then, in case the browser refilled it (some browsers' autofill does).
                    form.reset();
                    status(form, `<div class="green"><h3>Thank you for your ${escapeHtml(label)} Request</h3><h4>We'll get back to you as soon as possible</h4></div>`, 'is-sent');
                    sentTimer = setTimeout(() => {
                        sentTimer = null;
                        form.reset();
                        status(form, '');
                    }, 5000);
                } else {
                    const message = answer && answer.message && answer.message !== 'error'
                        ? answer.message
                        : 'Try reloading this page and resubmitting, or call us.';
                    status(form, `<div class="red"><h3>We couldn't send your ${escapeHtml(label)} Request</h3><h4>${escapeHtml(message)}</h4></div>`);
                }
                if (captchaOn && window.hcaptcha) {
                    window.hcaptcha.reset();   // a token works once: the visitor ticks the box again
                    button.disabled = true;
                } else {
                    button.disabled = false;
                }
            });

            // Starting on a new request clears the last one's thank-you (and keeps the timer from emptying it).
            form.addEventListener('input', clearSent);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initScroll();
        initMenu();
        initFleetFilter();
        initRequestForms();
    });
})();
