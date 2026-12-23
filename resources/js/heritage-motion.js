import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let ctx = null;

function initHeritageMotion() {
    if (ctx) {
        ctx.revert();
        ctx = null;
    }

    const mm = gsap.matchMedia();

    ctx = gsap.context(() => {
        // Respect reduced motion
        mm.add('(prefers-reduced-motion: reduce)', () => {
            gsap.set('[data-hero-anim], [data-reveal]', { clearProps: 'transform,opacity' });
        });

        // Desktop & non-reduced motion
        mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
            // Hero load sequence — opacity-safe & fast so LCP is never delayed
            gsap.from('[data-hero-anim]', {
                y: 18,
                opacity: 0.01,
                duration: 0.72,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });

            // Hero arch photo gentle parallax (max 40px)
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

            // Section reveals on scroll
            gsap.utils.toArray('[data-reveal]').forEach((section) => {
                gsap.from(section, {
                    y: 24,
                    opacity: 0,
                    duration: 0.75,
                    ease: 'expo.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 86%',
                        once: true,
                    },
                });
            });

            // Subtle magnetic hover on primary turmeric CTA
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

        // Mobile (lighter, no parallax/magnetic)
        mm.add('(max-width: 767px) and (prefers-reduced-motion: no-preference)', () => {
            gsap.utils.toArray('[data-reveal]').forEach((section) => {
                gsap.from(section, {
                    y: 16,
                    opacity: 0,
                    duration: 0.55,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 90%',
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
window.addEventListener('beforeunload', () => ctx?.revert());
