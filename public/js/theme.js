/*
|--------------------------------------------------------------------------
| Department of Land Title Settlement – new-theme behaviour
|--------------------------------------------------------------------------
| Back-to-top, fade-in on scroll and stat counters. Plain JS – no build step.
| The header (top bar + navbar) keeps its original script in public/js/app.js.
*/

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/* ── Back to top ───────────────────────────────────────────────── */
function initBackToTop() {
    const btn = document.querySelector('[data-back-to-top]');
    if (!btn) return;

    const toggle = () => {
        const show = window.scrollY > 400;
        btn.classList.toggle('opacity-0', !show);
        btn.classList.toggle('pointer-events-none', !show);
        btn.classList.toggle('translate-y-4', !show);
        btn.tabIndex = show ? 0 : -1;
    };
    toggle();
    window.addEventListener('scroll', toggle, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        document.getElementById('main-content')?.focus({ preventScroll: true });
    });
}

/* ── Fade-in on scroll (.fade-in) ──────────────────────────────── */
function initFadeIn() {
    const els = document.querySelectorAll('.fade-in');
    if (!els.length) return;
    if (reduceMotion.matches || !('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12 });
    els.forEach((el) => observer.observe(el));
}

/* ── Stat counters ([data-count-to]) ───────────────────────────────
   The final value is already in the HTML; this only animates up to it. */
function shortNumber(n) {
    const trim = (x) => x.toFixed(1).replace(/\.0$/, '');
    if (n >= 1_000_000) return `${trim(n / 1_000_000)}M`;
    if (n >= 10_000) return `${trim(n / 1_000)}K`;
    return Math.round(n).toLocaleString('en-US');
}

function initCounters() {
    const els = document.querySelectorAll('[data-count-to]');
    if (!els.length || reduceMotion.matches || !('IntersectionObserver' in window)) return;

    const run = (el) => {
        const target = Number(el.dataset.countTo);
        const duration = 1600;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = shortNumber(target * eased);
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            run(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.5 });
    els.forEach((el) => observer.observe(el));
}

/* ── Pop-ups (<dialog>) ────────────────────────────────────────────
   [data-dialog-open="id"] opens <dialog id="id">. The browser handles Esc,
   keeps focus inside and returns it to the button. Clicking the dimmed
   backdrop or a [data-dialog-close] button closes it. */
function initDialogs() {
    document.querySelectorAll('[data-dialog-open]').forEach((btn) => {
        const dialog = document.getElementById(btn.dataset.dialogOpen);
        if (!dialog || typeof dialog.showModal !== 'function') return;

        btn.addEventListener('click', () => {
            dialog.opener = btn;
            dialog.showModal();
            document.documentElement.style.overflow = 'hidden'; // no page scroll behind the pop-up
            dialog.querySelector('input')?.focus();
        });
    });

    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('close', () => {
            document.documentElement.style.overflow = '';
            dialog.opener?.focus(); // back to the tile that opened it
        });
        dialog.querySelectorAll('[data-dialog-close]').forEach((el) => el.addEventListener('click', () => dialog.close()));
        // A click on the backdrop lands on the <dialog> element itself
        dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initBackToTop();
    initFadeIn();
    initCounters();
    initDialogs();
});
