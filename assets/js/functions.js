/* ARENA | Non-invasive user interface effects and optional display preference. */
(() => {
    'use strict';
    const doc = document;
    const root = doc.documentElement;
    root.classList.add('js-enabled');
    const $ = (selector, scope = doc) => scope.querySelector(selector);
    const $$ = (selector, scope = doc) => [...scope.querySelectorAll(selector)];
    const mediaReduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const cookieName = 'arena_motion_v1';
    const allowed = new Set(['system', 'reduced']);
    const readPreference = () => {
        const found = doc.cookie.split(';').map(value => value.trim()).find(value => value.startsWith(cookieName + '='));
        const value = found?.slice(cookieName.length + 1) || '';
        return allowed.has(value) ? value : null;
    };
    const writePreference = value => {
        if (!allowed.has(value)) return;
        const secure = location.protocol === 'https:' ? '; Secure' : '';
        doc.cookie = cookieName + '=' + value + '; Max-Age=15552000; Path=/; SameSite=Lax' + secure;
    };
    const deletePreference = () => {
        const secure = location.protocol === 'https:' ? '; Secure' : '';
        doc.cookie = cookieName + '=; Max-Age=0; Path=/; SameSite=Lax' + secure;
    };

    let saved = readPreference();
    let motion = saved || 'system';
    const reduced = () => motion === 'reduced' || mediaReduce.matches;

    // A lightweight, visibility-aware ambient particle field; no network traffic.
    const canvas = $('#starfield');
    const ctx = canvas?.getContext('2d');
    let width = 0, height = 0, particles = [], raf = 0, last = 0;
    const canAnimate = () => !!ctx && !reduced() && !doc.hidden;
    const seed = () => {
        if (!ctx) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const count = Math.min(85, Math.max(18, Math.round(width * height / 18000)));
        particles = Array.from({ length: count }, () => ({
            x: Math.random() * width, y: Math.random() * height,
            r: .4 + Math.random() * 1.15, speed: .12 + Math.random() * .30,
            a: .14 + Math.random() * .45,
        }));
    };
    const frame = time => {
        raf = 0;
        if (!canAnimate()) return;
        if (time - last >= 32) {
            const dt = Math.min(3, (time - last) / 32 || 1);
            last = time;
            ctx.clearRect(0, 0, width, height);
            for (const p of particles) {
                p.y -= p.speed * dt;
                p.x += .035 * dt;
                if (p.y < -3) p.y = height + 3;
                if (p.x > width + 3) p.x = -3;
                ctx.beginPath();
                ctx.fillStyle = 'rgba(126,223,241,' + p.a.toFixed(2) + ')';
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();
            }
        }
        raf = requestAnimationFrame(frame);
    };
    const stop = () => {
        if (raf) cancelAnimationFrame(raf);
        raf = 0;
        last = 0;
        ctx?.clearRect(0, 0, width, height);
    };
    const refreshMotion = () => {
        root.classList.toggle('motion-reduced', reduced());
        if (!canAnimate()) { stop(); return; }
        if (!width || !height) seed();
        if (!raf) raf = requestAnimationFrame(frame);
    };
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (canAnimate()) { seed(); refreshMotion(); }
        }, 180);
    }, { passive: true });
    doc.addEventListener('visibilitychange', refreshMotion);
    mediaReduce.addEventListener('change', refreshMotion);
    refreshMotion();

    // Mobile navigation stays usable without Bootstrap JavaScript.
    const menuToggle = $('#menu-toggle');
    const menu = $('#primary-links');
    const closeMenu = () => {
        menu?.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
    };
    menuToggle?.addEventListener('click', () => {
        const opened = menu?.classList.toggle('is-open') || false;
        menuToggle.setAttribute('aria-expanded', String(opened));
    });
    $$('#primary-links a').forEach(link => link.addEventListener('click', closeMenu));
    doc.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menu?.classList.contains('is-open')) {
            closeMenu();
            menuToggle?.focus();
        }
    });

    // Active page navigation is rendered server-side. No selector is built from external URLs.
    // Real client-side UTC clock; no server status is inferred or simulated.
    const clock = $('#utc-clock');
    const utcFormat = new Intl.DateTimeFormat('en-GB', { timeZone: 'UTC', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
    const updateClock = () => {
        if (!clock) return;
        const now = new Date();
        clock.textContent = utcFormat.format(now);
        clock.dateTime = now.toISOString();
    };
    let clockTimer = 0;
    const syncClock = () => {
        if (clockTimer) clearInterval(clockTimer);
        clockTimer = 0;
        if (!doc.hidden) { updateClock(); clockTimer = setInterval(updateClock, 1000); }
    };
    doc.addEventListener('visibilitychange', syncClock);
    syncClock();

    // Optional host-only display cookie. No analytics, personal data, or tracking.
    const dialog = $('#preferences-dialog');
    const form = $('#preferences-form');
    const remember = $('#remember-preference');
    const status = $('#preferences-status');
    let opener = null;
    const syncForm = () => {
        const radio = form?.querySelector('input[name=motion][value="' + motion + '"]');
        if (radio) radio.checked = true;
        if (remember) remember.checked = saved !== null;
        if (status) status.textContent = '';
    };
    $$('[data-open-preferences]').forEach(button => button.addEventListener('click', () => {
        if (!dialog || dialog.open) return;
        opener = button;
        syncForm();
        dialog.showModal();
    }));
    $$('[data-close-preferences]').forEach(button => button.addEventListener('click', () => dialog?.close()));
    dialog?.addEventListener('close', () => opener?.focus());
    form?.addEventListener('submit', event => {
        event.preventDefault();
        const value = new FormData(form).get('motion');
        if (!allowed.has(value)) return;
        motion = value;
        if (remember?.checked) writePreference(value);
        else deletePreference();
        saved = readPreference();
        refreshMotion();
        if (status) status.textContent = remember?.checked && saved !== value
            ? 'Applied for this visit. Your browser did not save the preference.'
            : 'Preferences applied.';
        if (!remember?.checked || saved === value) dialog?.close();
    });
    $('#clear-preferences')?.addEventListener('click', () => {
        deletePreference();
        saved = readPreference();
        motion = 'system';
        refreshMotion();
        syncForm();
        if (status) status.textContent = saved ? 'Your browser did not clear the cookie.' : 'Saved preference cleared.';
    });
    // Progressive enhancement only: server validation remains authoritative.
    // This announces format readiness without validating discovery correctness locally.
    $$('.capture-form').forEach(form => {
        const input = $('input[name=flag]', form);
        const feedback = $('.capture-feedback', form);
        if (!input || !feedback) return;
        const update = () => {
            feedback.hidden = input.value.length === 0;
            const valid = input.validity.valid;
            feedback.textContent = valid ? 'Format accepted. Ready to submit.' : 'Check the prefix, S1_ marker, and sixteen uppercase hexadecimal characters.';
            feedback.classList.toggle('capture-format-good', valid);
            feedback.classList.toggle('capture-format-error', !valid);
        };
        input.addEventListener('input', update);
        input.addEventListener('blur', update);
        update();
    });
})();
