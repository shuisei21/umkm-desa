import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let ctx = null;
let countdownTimer = null;

function initNavbar() {
    const nav = document.getElementById('he-navbar');
    if (nav && nav.dataset.isHome === '1') {
        const update = () => {
            nav.classList.toggle('he-nav-scrolled', window.scrollY > 36);
        };
        update();
        window.removeEventListener('scroll', window.__heNavScroll);
        window.__heNavScroll = update;
        window.addEventListener('scroll', update, { passive: true });
    }

    const toggle = document.getElementById('he-menu-toggle');
    const drawer = document.getElementById('he-mobile-drawer');
    const iconMenu = document.getElementById('he-icon-menu');
    const iconClose = document.getElementById('he-icon-close');
    if (toggle && drawer && !toggle.dataset.bound) {
        toggle.dataset.bound = '1';
        toggle.addEventListener('click', () => {
            const isHidden = drawer.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', String(!isHidden));
            iconMenu?.classList.toggle('hidden', !isHidden);
            iconClose?.classList.toggle('hidden', isHidden);
        });
    }
}

function initCountdowns() {
    if (countdownTimer) {
        clearInterval(countdownTimer);
        countdownTimer = null;
    }

    const nodes = document.querySelectorAll('[data-countdown-end]');
    if (!nodes.length) return;

    const pad = (n) => String(Math.max(0, n)).padStart(2, '0');
    const tick = () => {
        nodes.forEach((el) => {
            const target = new Date(el.dataset.countdownEnd).getTime();
            const diff = Math.max(0, target - Date.now());
            const dEl = el.querySelector('[data-cd-days]');
            const hEl = el.querySelector('[data-cd-hours]');
            const mEl = el.querySelector('[data-cd-minutes]');
            const sEl = el.querySelector('[data-cd-seconds]');
            if (dEl) dEl.textContent = pad(Math.floor(diff / 86400000));
            if (hEl) hEl.textContent = pad(Math.floor((diff / 3600000) % 24));
            if (mEl) mEl.textContent = pad(Math.floor((diff / 60000) % 60));
            if (sEl) sEl.textContent = pad(Math.floor((diff / 1000) % 60));
        });
    };
    tick();
    countdownTimer = setInterval(tick, 1000);
}

function initHeritageMotion() {
    initNavbar();
    initCountdowns();

    if (ctx) {
        ctx.revert();
        ctx = null;
    }

    const mm = gsap.matchMedia();

    ctx = gsap.context(() => {
        mm.add('(prefers-reduced-motion: reduce)', () => {
            gsap.set('[data-hero-anim], [data-reveal]', { clearProps: 'transform,opacity' });
        });

        mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
            gsap.from('[data-hero-anim]', {
                y: 18,
                opacity: 0.01,
                duration: 0.72,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });

            const parallaxEl = document.querySelector('[data-hero-parallax]');
            if (parallaxEl) {
                gsap.to(parallaxEl, {
                    y: 36,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: parallaxEl.closest('section'),
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                });
            }

            gsap.utils.toArray('[data-reveal]').forEach((section) => {
                gsap.from(section, {
                    y: 22,
                    opacity: 0,
                    duration: 0.72,
                    ease: 'expo.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });

            document.querySelectorAll('[data-magnetic]').forEach((btn) => {
                const move = (e) => {
                    const rect = btn.getBoundingClientRect();
                    const x = (e.clientX - rect.left - rect.width / 2) * 0.16;
                    const y = (e.clientY - rect.top - rect.height / 2) * 0.16;
                    gsap.to(btn, { x, y, duration: 0.3, ease: 'power3.out' });
                };
                const reset = () => {
                    gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'power3.out' });
                };
                btn.addEventListener('pointermove', move);
                btn.addEventListener('pointerleave', reset);
            });
        });

        mm.add('(max-width: 767px) and (prefers-reduced-motion: no-preference)', () => {
            gsap.utils.toArray('[data-reveal]').forEach((section) => {
                gsap.from(section, {
                    y: 14,
                    opacity: 0,
                    duration: 0.55,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 92%',
                        once: true,
                    },
                });
            });
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeritageMotion, { once: true });
} else {
    initHeritageMotion();
}

document.addEventListener('livewire:navigated', initHeritageMotion);
window.addEventListener('beforeunload', () => {
    ctx?.revert();
    if (countdownTimer) clearInterval(countdownTimer);
});
