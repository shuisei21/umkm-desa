import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let ctx = null;
let countdownTimer = null;
let cleanupHero3D = null;
let hero3DToken = 0;

function shouldEnableHero3D() {
    if (window.innerWidth < 768) return false;
    if (prefersReducedMotion()) return false;
    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (conn && (conn.saveData || /2g/.test(conn.effectiveType || ''))) return false;
    return true;
}

function initHero3D() {
    const myToken = ++hero3DToken;
    if (cleanupHero3D) {
        cleanupHero3D();
        cleanupHero3D = null;
    }

    const slot = document.querySelector('[data-hero-3d-slot]');
    if (!slot || !shouldEnableHero3D()) return;

    // Lazy-load Three.js hanya setelah idle/paint pertama agar LCP & TTI tetap ringan
    const boot = () => {
        if (myToken !== hero3DToken) return;
        import('./hero-village-3d.js')
            .then(({ mountHeroVillage3D }) => {
                if (myToken !== hero3DToken || !document.body.contains(slot)) return;
                if (cleanupHero3D) {
                    cleanupHero3D();
                    cleanupHero3D = null;
                }
                cleanupHero3D = mountHeroVillage3D(slot);
            })
            .catch(() => {
                // Biarkan poster statis tetap tampil jika chunk gagal dimuat
            });
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(boot, { timeout: 1200 });
    } else {
        setTimeout(boot, 250);
    }
}

function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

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

function setCountdownDigit(el, value, animate) {
    if (!el) return;
    if (el.textContent === value) return;
    el.textContent = value;
    if (animate && !prefersReducedMotion()) {
        gsap.fromTo(
            el,
            { y: -10, opacity: 0.3 },
            { y: 0, opacity: 1, duration: 0.35, ease: 'power3.out', overwrite: 'auto' }
        );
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
    let firstRun = true;

    const tick = () => {
        nodes.forEach((el) => {
            const target = new Date(el.dataset.countdownEnd).getTime();
            const diff = Math.max(0, target - Date.now());
            const animate = !firstRun;
            setCountdownDigit(el.querySelector('[data-cd-days]'), pad(Math.floor(diff / 86400000)), animate);
            setCountdownDigit(el.querySelector('[data-cd-hours]'), pad(Math.floor((diff / 3600000) % 24)), animate);
            setCountdownDigit(el.querySelector('[data-cd-minutes]'), pad(Math.floor((diff / 60000) % 60)), animate);
            setCountdownDigit(el.querySelector('[data-cd-seconds]'), pad(Math.floor((diff / 1000) % 60)), animate);
        });
        firstRun = false;
    };
    tick();
    countdownTimer = setInterval(tick, 1000);
}

function initHeritageMotion() {
    initNavbar();
    initCountdowns();
    initHero3D();

    if (ctx) {
        ctx.revert();
        ctx = null;
    }

    ctx = gsap.context(() => {
        const mm = gsap.matchMedia();

        // Reduced motion: pastikan semua elemen tampil instan tanpa animasi
        mm.add('(prefers-reduced-motion: reduce)', () => {
            gsap.set(
                '#he-navbar, [data-hero-eyebrow], [data-hero-line], [data-hero-copy], [data-hero-cta], [data-hero-arch], [data-hero-float], [data-service-item], [data-product-card]',
                { clearProps: 'transform,opacity' }
            );
        });

        // Desktop: sequence hero (<1.6s), parallax <=40px, strip layanan, stagger kartu produk, cursor tilt kategori
        mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
            const heroSection = document.querySelector('[data-hero-arch]')?.closest('section');

            // 1. Load hero timeline berurutan (total ~1.42s, tidak menunda LCP)
            if (heroSection) {
                const tl = gsap.timeline({
                    defaults: { ease: 'power3.out', clearProps: 'transform,opacity' },
                });

                tl.from('#he-navbar', { opacity: 0.01, y: -8, duration: 0.48 }, 0)
                    .from('[data-hero-eyebrow]', { opacity: 0, y: 12, duration: 0.48 }, 0.08)
                    .from('[data-hero-line]', { yPercent: 105, opacity: 0, duration: 0.62, stagger: 0.1 }, 0.16)
                    .from('[data-hero-copy]', { y: 14, opacity: 0, duration: 0.52 }, 0.42)
                    .from('[data-hero-cta]', { y: 14, opacity: 0, duration: 0.5 }, 0.54)
                    .from('[data-hero-arch]', { y: 28, opacity: 0.88, duration: 0.72, ease: 'expo.out' }, 0.58)
                    .from('[data-hero-float]', { y: 18, opacity: 0, duration: 0.56, ease: 'power3.out' }, 0.86);
            }

            // 2. Parallax tipis pada gapura & kartu melayang saat scroll (maks 40px)
            const parallaxArch = document.querySelector('[data-hero-parallax]');
            if (parallaxArch && heroSection) {
                gsap.to(parallaxArch, {
                    y: 36,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: heroSection,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                });
            }
            const parallaxFloat = document.querySelector('[data-hero-float-parallax]');
            if (parallaxFloat && heroSection) {
                gsap.to(parallaxFloat, {
                    y: -22,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: heroSection,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                });
            }

            // 3. Strip layanan: muncul bertahap sekali saat masuk viewport
            const serviceStrip = document.querySelector('[data-service-strip]');
            if (serviceStrip) {
                gsap.from(serviceStrip.querySelectorAll('[data-service-item]'), {
                    y: 14,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.08,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: serviceStrip,
                        start: 'top 92%',
                        once: true,
                    },
                });
            }

            // 6. Kartu produk: reveal bertahap dengan stagger (tanpa animasi di setiap bagian lain)
            gsap.utils.toArray('[data-product-grid]').forEach((grid) => {
                const cards = grid.querySelectorAll('[data-product-card]');
                if (!cards.length) return;
                gsap.from(cards, {
                    y: 22,
                    opacity: 0,
                    duration: 0.62,
                    stagger: 0.07,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: grid,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });

            // 7. Tile kategori: ilustrasi bergeser halus mengikuti kursor (desktop saja, quickTo 60fps)
            const cleanups = [];
            document.querySelectorAll('[data-cat-tile]').forEach((tile) => {
                const media = tile.querySelector('[data-cat-media]');
                if (!media) return;
                const xTo = gsap.quickTo(media, 'x', { duration: 0.45, ease: 'power3.out' });
                const yTo = gsap.quickTo(media, 'y', { duration: 0.45, ease: 'power3.out' });
                const onMove = (e) => {
                    const rect = tile.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    const ny = (e.clientY - rect.top) / rect.height - 0.5;
                    xTo(nx * 14);
                    yTo(ny * 10);
                };
                const onLeave = () => {
                    xTo(0);
                    yTo(0);
                };
                tile.addEventListener('pointermove', onMove);
                tile.addEventListener('pointerleave', onLeave);
                cleanups.push(() => {
                    tile.removeEventListener('pointermove', onMove);
                    tile.removeEventListener('pointerleave', onLeave);
                });
            });

            // Hover magnetik halus pada CTA utama
            document.querySelectorAll('[data-magnetic]').forEach((btn) => {
                const xTo = gsap.quickTo(btn, 'x', { duration: 0.3, ease: 'power3.out' });
                const yTo = gsap.quickTo(btn, 'y', { duration: 0.3, ease: 'power3.out' });
                const move = (e) => {
                    const rect = btn.getBoundingClientRect();
                    xTo((e.clientX - rect.left - rect.width / 2) * 0.14);
                    yTo((e.clientY - rect.top - rect.height / 2) * 0.14);
                };
                const reset = () => {
                    xTo(0);
                    yTo(0);
                };
                btn.addEventListener('pointermove', move);
                btn.addEventListener('pointerleave', reset);
                cleanups.push(() => {
                    btn.removeEventListener('pointermove', move);
                    btn.removeEventListener('pointerleave', reset);
                });
            });

            return () => cleanups.forEach((fn) => fn());
        });

        // Mobile: gerak lebih ringan, tanpa cursor tracking & parallax berat
        mm.add('(max-width: 767px) and (prefers-reduced-motion: no-preference)', () => {
            const serviceStrip = document.querySelector('[data-service-strip]');
            if (serviceStrip) {
                gsap.from(serviceStrip.querySelectorAll('[data-service-item]'), {
                    y: 12,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.06,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: serviceStrip,
                        start: 'top 94%',
                        once: true,
                    },
                });
            }

            gsap.utils.toArray('[data-product-grid]').forEach((grid) => {
                const cards = grid.querySelectorAll('[data-product-card]');
                if (!cards.length) return;
                gsap.from(cards, {
                    y: 14,
                    opacity: 0,
                    duration: 0.52,
                    stagger: 0.05,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: grid,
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
    cleanupHero3D?.();
    if (countdownTimer) clearInterval(countdownTimer);
});
