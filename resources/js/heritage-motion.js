import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let mm = null;
let heroBgToken = 0;
let refreshTimer = null;
let mounted = false;
let isNavigating = false;
let livewireHooked = false;

function scheduleScrollTriggerRefresh() {
    if (refreshTimer) clearTimeout(refreshTimer);
    refreshTimer = setTimeout(() => {
        refreshTimer = null;
        if (mounted) {
            ScrollTrigger.refresh();
        }
    }, 140);
}

/**
 * Hero Spotlight: transisi silang lembut (opacity + micro-scale + visibility via CSS)
 * dengan pause otomatis saat hover (pointer fine), fokus, tab hidden, atau di luar viewport.
 */
function setupHeroSpotlight({ reduceMotion, finePointer }) {
    const root = document.querySelector('[data-hero-spotlight]');
    if (!root) return () => {};

    const slides = Array.from(root.querySelectorAll('[data-spotlight-slide]'));
    const dots = Array.from(root.querySelectorAll('[data-spotlight-dot]'));
    if (slides.length <= 1) return () => {};

    let current = Math.max(0, slides.findIndex((s) => s.dataset.active === 'true'));
    let paused = false;
    let inView = true;
    let intervalId = null;

    const show = (nextIndex) => {
        const target = (nextIndex + slides.length) % slides.length;
        if (target === current) return;
        current = target;

        slides.forEach((slide, i) => {
            const active = i === current;
            slide.dataset.active = active ? 'true' : 'false';
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            slide.setAttribute('tabindex', active ? '0' : '-1');
        });

        dots.forEach((dot, i) => {
            dot.setAttribute('aria-pressed', i === current ? 'true' : 'false');
        });
    };

    const startTimer = () => {
        if (reduceMotion || intervalId) return;
        intervalId = setInterval(() => {
            if (!paused && inView && !document.hidden) {
                show(current + 1);
            }
        }, 6200);
    };

    const stopTimer = () => {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
    };

    const onEnter = () => { paused = true; };
    const onLeave = () => { paused = false; };
    const onFocusIn = () => { paused = true; };
    const onFocusOut = (e) => {
        if (!root.contains(e.relatedTarget)) paused = false;
    };

    const cleanups = [];

    dots.forEach((dot, idx) => {
        const onClick = () => {
            show(idx);
            stopTimer();
            startTimer();
        };
        dot.addEventListener('click', onClick);
        cleanups.push(() => dot.removeEventListener('click', onClick));
    });

    if (finePointer) {
        root.addEventListener('pointerenter', onEnter);
        root.addEventListener('pointerleave', onLeave);
        cleanups.push(() => {
            root.removeEventListener('pointerenter', onEnter);
            root.removeEventListener('pointerleave', onLeave);
        });
    }

    root.addEventListener('focusin', onFocusIn);
    root.addEventListener('focusout', onFocusOut);
    cleanups.push(() => {
        root.removeEventListener('focusin', onFocusIn);
        root.removeEventListener('focusout', onFocusOut);
    });

    const io = new IntersectionObserver(
        (entries) => {
            inView = entries.some((entry) => entry.isIntersecting);
        },
        { threshold: 0.05 }
    );
    io.observe(root);
    cleanups.push(() => io.disconnect());

    startTimer();

    return () => {
        stopTimer();
        cleanups.forEach((fn) => fn());
    };
}

/**
 * Lazy-load Three.js Hero Background hanya jika tidak reduced-motion.
 */
function setupHeroTerraceBg({ reduceMotion }) {
    const myToken = ++heroBgToken;
    const slot = document.querySelector('[data-hero-terrace-bg]');
    if (!slot || reduceMotion) return () => {};

    let disposeScene = null;
    let idleHandle = null;
    let timeoutHandle = null;
    let cancelled = false;

    const boot = () => {
        if (cancelled || myToken !== heroBgToken) return;
        import('./hero-terrace-bg.js')
            .then(({ mountHeroTerraceBg }) => {
                if (cancelled || myToken !== heroBgToken || !document.body.contains(slot)) return;
                disposeScene = mountHeroTerraceBg(slot);
            })
            .catch(() => {
                // Static tonal fallback tetap tampil bila WebGL/chunk gagal
            });
    };

    if ('requestIdleCallback' in window) {
        idleHandle = window.requestIdleCallback(boot, { timeout: 850 });
    } else {
        timeoutHandle = setTimeout(boot, 160);
    }

    return () => {
        cancelled = true;
        if (idleHandle !== null && 'cancelIdleCallback' in window) {
            window.cancelIdleCallback(idleHandle);
        }
        if (timeoutHandle !== null) {
            clearTimeout(timeoutHandle);
        }
        disposeScene?.();
        disposeScene = null;
    };
}

/**
 * Floating Pill Navbar:
 * - Stabil tanpa layout thrashing (tidak mengubah width/height/padding saat scroll).
 * - Sliding hairline emas berbasis transform GPU (translateX + scaleX).
 * - Mobile drawer dengan ease-out di masuk (240ms) dan keluar (180ms) serta visibility gating.
 */
function setupNavbar({ reduceMotion, finePointer }) {
    const header = document.getElementById('he-navbar');
    const pill = header?.querySelector('[data-nav-pill]');
    if (!header || !pill) return () => {};

    const cleanups = [];

    // 1. Scroll transition (Opsi 1: Seamless Hero Bar -> Floating Glass Pill)
    const updateScroll = () => {
        const scrolled = window.scrollY > 36;
        header.classList.toggle('is-scrolled', scrolled);
        pill.classList.toggle('is-scrolled', scrolled);
    };
    updateScroll();
    window.addEventListener('scroll', updateScroll, { passive: true });
    cleanups.push(() => window.removeEventListener('scroll', updateScroll));

    // 2. Sliding hairline indicator (100% GPU transform: x + scaleX, cached metrics)
    const navContainer = header.querySelector('[data-nav-links]');
    const indicator = navContainer?.querySelector('[data-nav-indicator]');
    const navLinks = navContainer ? Array.from(navContainer.querySelectorAll('[data-nav-link]')) : [];
    const activeLink = navLinks.find((el) => el.dataset.navActive === '1') || null;

    if (navContainer && indicator && navLinks.length > 0) {
        const metrics = new Map();

        const measureLinks = () => {
            const containerRect = navContainer.getBoundingClientRect();
            navLinks.forEach((link) => {
                const rect = link.getBoundingClientRect();
                const inset = 14;
                const width = Math.max(12, rect.width - inset * 2);
                const x = rect.left - containerRect.left + inset;
                metrics.set(link, { x, width });
            });
        };

        const moveIndicator = (target, instant = false) => {
            if (!target) {
                if (instant || reduceMotion) {
                    gsap.set(indicator, { opacity: 0, scaleX: 0 });
                } else {
                    gsap.to(indicator, { opacity: 0, duration: 0.16, ease: 'power3.out', overwrite: 'auto' });
                }
                return;
            }

            const m = metrics.get(target);
            if (!m) return;

            if (instant || reduceMotion) {
                gsap.set(indicator, { x: m.x, scaleX: m.width, opacity: 1 });
            } else {
                gsap.to(indicator, {
                    x: m.x,
                    scaleX: m.width,
                    opacity: 1,
                    duration: 0.24,
                    ease: 'power3.out',
                    overwrite: 'auto',
                });
            }
        };

        measureLinks();
        moveIndicator(activeLink, true);

        navLinks.forEach((link) => {
            const onFocus = () => moveIndicator(link, false);
            link.addEventListener('focus', onFocus);
            cleanups.push(() => link.removeEventListener('focus', onFocus));

            if (finePointer) {
                const onEnter = () => moveIndicator(link, false);
                link.addEventListener('pointerenter', onEnter);
                cleanups.push(() => link.removeEventListener('pointerenter', onEnter));
            }
        });

        const onNavLeave = () => moveIndicator(activeLink, false);
        const onNavFocusOut = (e) => {
            if (!navContainer.contains(e.relatedTarget)) {
                moveIndicator(activeLink, false);
            }
        };

        if (finePointer) {
            navContainer.addEventListener('pointerleave', onNavLeave);
            cleanups.push(() => navContainer.removeEventListener('pointerleave', onNavLeave));
        }
        navContainer.addEventListener('focusout', onNavFocusOut);
        cleanups.push(() => navContainer.removeEventListener('focusout', onNavFocusOut));

        const ro = new ResizeObserver(() => {
            measureLinks();
            moveIndicator(activeLink, true);
        });
        ro.observe(navContainer);
        cleanups.push(() => ro.disconnect());
    }

    // 3. Cart badge pulse (hanya saat item bertambah)
    const countNode = header.querySelector('[data-cart-count]');
    const cartBadge = header.querySelector('[data-cart-badge]');
    const pulseCartBadge = () => {
        if (!cartBadge || reduceMotion) return;
        gsap.fromTo(
            cartBadge,
            { scale: 1 },
            {
                scale: 1.32,
                duration: 0.18,
                ease: 'power3.out',
                yoyo: true,
                repeat: 1,
                clearProps: 'transform',
                overwrite: 'auto',
            }
        );
    };

    if (countNode) {
        const currentCount = parseInt(countNode.dataset.cartCount || '0', 10);
        try {
            const prevRaw = sessionStorage.getItem('kopdes_cart_count');
            const prevCount = prevRaw !== null ? parseInt(prevRaw, 10) : currentCount;
            if (currentCount > prevCount && cartBadge) {
                pulseCartBadge();
            }
            sessionStorage.setItem('kopdes_cart_count', String(currentCount));
        } catch {
            // Abaikan bila sessionStorage tidak tersedia
        }
    }
    window.addEventListener('cart-updated', pulseCartBadge);
    cleanups.push(() => window.removeEventListener('cart-updated', pulseCartBadge));

    // 4. Mobile floating panel: interruptible, ease-out pada masuk & keluar, visibility gating
    const toggle = document.getElementById('he-menu-toggle');
    const drawer = document.getElementById('he-mobile-drawer');
    const iconMenu = document.getElementById('he-icon-menu');
    const iconClose = document.getElementById('he-icon-close');

    if (toggle && drawer) {
        let isMobileOpen = false;
        let drawerTween = null;

        const openMenu = () => {
            if (isMobileOpen) return;
            isMobileOpen = true;
            drawerTween?.kill();

            drawer.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu navigasi');
            iconMenu?.classList.add('hidden');
            iconClose?.classList.remove('hidden');

            if (reduceMotion) {
                gsap.set(drawer, { clearProps: 'transform,opacity,visibility' });
            } else {
                drawerTween = gsap.fromTo(
                    drawer,
                    { y: -8, scale: 0.98, autoAlpha: 0 },
                    {
                        y: 0,
                        scale: 1,
                        autoAlpha: 1,
                        duration: 0.24,
                        ease: 'power3.out',
                        clearProps: 'transform',
                        overwrite: 'auto',
                    }
                );
            }
        };

        const closeMenu = (returnFocus = false) => {
            if (!isMobileOpen) return;
            isMobileOpen = false;
            drawerTween?.kill();

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');
            iconMenu?.classList.remove('hidden');
            iconClose?.classList.add('hidden');

            if (reduceMotion) {
                drawer.classList.add('hidden');
                gsap.set(drawer, { clearProps: 'transform,opacity,visibility' });
            } else {
                drawerTween = gsap.to(drawer, {
                    y: -6,
                    scale: 0.985,
                    autoAlpha: 0,
                    duration: 0.18,
                    ease: 'power3.out',
                    overwrite: 'auto',
                    onComplete: () => {
                        if (!isMobileOpen) {
                            drawer.classList.add('hidden');
                            gsap.set(drawer, { clearProps: 'transform,opacity,visibility' });
                        }
                    },
                });
            }

            if (returnFocus) {
                toggle.focus();
            }
        };

        const onToggleClick = (e) => {
            e.stopPropagation();
            if (isMobileOpen) closeMenu(false);
            else openMenu();
        };
        const onDocClick = (e) => {
            if (isMobileOpen && !header.contains(e.target)) closeMenu(false);
        };
        const onKeyDown = (e) => {
            if (e.key === 'Escape' && isMobileOpen) closeMenu(true);
        };

        toggle.addEventListener('click', onToggleClick);
        document.addEventListener('click', onDocClick);
        document.addEventListener('keydown', onKeyDown);
        cleanups.push(() => {
            drawerTween?.kill();
            toggle.removeEventListener('click', onToggleClick);
            document.removeEventListener('click', onDocClick);
            document.removeEventListener('keydown', onKeyDown);
        });
    }

    return () => cleanups.forEach((fn) => fn());
}

/**
 * Countdown Etalase Musiman: tenang, hemat CPU (pause saat tab hidden), tangani state berakhir.
 */
function setupCountdowns({ reduceMotion }) {
    const nodes = Array.from(document.querySelectorAll('[data-countdown-end]'));
    if (!nodes.length) return () => {};

    const pad = (n) => String(Math.max(0, n)).padStart(2, '0');
    let firstRun = true;

    const updateDigit = (el, value, animate) => {
        if (!el || el.textContent === value) return;
        el.textContent = value;
        if (animate && !reduceMotion) {
            gsap.fromTo(
                el,
                { y: -6, opacity: 0.4 },
                { y: 0, opacity: 1, duration: 0.24, ease: 'power3.out', clearProps: 'transform,opacity', overwrite: 'auto' }
            );
        }
    };

    const tick = () => {
        if (document.hidden && !firstRun) return;
        nodes.forEach((el) => {
            const target = new Date(el.dataset.countdownEnd).getTime();
            const diff = Math.max(0, target - Date.now());
            const animate = !firstRun;

            if (diff === 0) {
                const wrap = el.querySelector('[data-cd-wrap]');
                const ended = el.querySelector('[data-cd-ended]');
                if (wrap) wrap.classList.add('hidden');
                if (ended) ended.classList.remove('hidden');
            }

            updateDigit(el.querySelector('[data-cd-days]'), pad(Math.floor(diff / 86400000)), animate);
            updateDigit(el.querySelector('[data-cd-hours]'), pad(Math.floor((diff / 3600000) % 24)), animate);
            updateDigit(el.querySelector('[data-cd-minutes]'), pad(Math.floor((diff / 60000) % 60)), animate);
            updateDigit(el.querySelector('[data-cd-seconds]'), pad(Math.floor((diff / 1000) % 60)), animate);
        });
        firstRun = false;
    };

    tick();
    const timerId = setInterval(tick, 1000);
    const onVisibility = () => {
        if (!document.hidden) tick();
    };
    document.addEventListener('visibilitychange', onVisibility);

    return () => {
        clearInterval(timerId);
        document.removeEventListener('visibilitychange', onVisibility);
    };
}

function unmountHeritageMotion() {
    heroBgToken++;
    if (refreshTimer) {
        clearTimeout(refreshTimer);
        refreshTimer = null;
    }
    if (mm) {
        mm.revert();
        mm = null;
    }
    mounted = false;
}

function mountHeritageMotion() {
    if (mounted) {
        unmountHeritageMotion();
    }
    mounted = true;

    let heroPlayed = false;

    mm = gsap.matchMedia();

    mm.add(
        {
            isDesktop: '(min-width: 768px)',
            isMobile: '(max-width: 767px)',
            reduceMotion: '(prefers-reduced-motion: reduce)',
            finePointer: '(hover: hover) and (pointer: fine)',
        },
        (context) => {
            const { isDesktop, reduceMotion, finePointer } = context.conditions;

            const stopNavbar = setupNavbar({ reduceMotion, finePointer });
            const stopCountdowns = setupCountdowns({ reduceMotion });
            const stopHeroBg = setupHeroTerraceBg({ reduceMotion });
            const stopSpotlight = setupHeroSpotlight({ reduceMotion, finePointer });

            if (reduceMotion) {
                gsap.set(
                    '[data-hero-line], [data-hero-copy], [data-hero-search], [data-hero-links], [data-hero-spotlight], [data-service-item], [data-product-grid] [data-product-card]',
                    { clearProps: 'transform,opacity,visibility' }
                );
                return () => {
                    stopNavbar();
                    stopCountdowns();
                    stopHeroBg();
                    stopSpotlight();
                };
            }

            // 1. Koreografi Hero Entrance: Lead -> Support -> Visual (gap mengecil, tidak menahan klik)
            const heroLines = document.querySelectorAll('[data-hero-line]');
            if (heroLines.length && !heroPlayed) {
                heroPlayed = true;
                const tl = gsap.timeline({
                    defaults: { ease: 'power3.out', clearProps: 'transform,opacity' },
                });

                // Lead: baris headline naik dari clip-mask dengan overlap rapat (85ms)
                tl.from(
                    heroLines,
                    {
                        yPercent: 100,
                        opacity: 0,
                        duration: isDesktop ? 0.58 : 0.46,
                        stagger: 0.085,
                    },
                    0
                );

                // Support 1: subheadline (mulai 160ms, gap 75ms setelah baris ke-2)
                const heroCopy = document.querySelector('[data-hero-copy]');
                if (heroCopy) {
                    tl.from(
                        heroCopy,
                        { y: isDesktop ? 12 : 8, opacity: 0, duration: isDesktop ? 0.46 : 0.38 },
                        0.16
                    );
                }

                // Support 2: search bar utama (mulai 225ms, gap 65ms)
                const heroSearch = document.querySelector('[data-hero-search]');
                if (heroSearch) {
                    tl.from(
                        heroSearch,
                        { y: isDesktop ? 10 : 6, opacity: 0, duration: isDesktop ? 0.44 : 0.36 },
                        0.225
                    );
                }

                // Support 3: link aksi sekunder (mulai 280ms, gap 55ms)
                const heroLinks = document.querySelector('[data-hero-links]');
                if (heroLinks) {
                    tl.from(
                        heroLinks,
                        { y: isDesktop ? 8 : 4, opacity: 0, duration: isDesktop ? 0.4 : 0.34 },
                        0.28
                    );
                }

                // Support Visual: bingkai spotlight masuk lembut bersama copy (tidak menyaingi headline)
                const heroSpotlight = document.querySelector('[data-hero-spotlight]');
                if (heroSpotlight) {
                    tl.from(
                        heroSpotlight,
                        {
                            y: isDesktop ? 16 : 10,
                            scale: 0.97,
                            opacity: 0,
                            duration: isDesktop ? 0.62 : 0.48,
                        },
                        0.18
                    );
                }
            }

            // 2. Strip layanan: masuk bertahap sekali saat terlihat
            const serviceStrip = document.querySelector('[data-service-strip]');
            if (serviceStrip) {
                const items = serviceStrip.querySelectorAll('[data-service-item]');
                if (items.length) {
                    gsap.from(items, {
                        y: isDesktop ? 12 : 8,
                        opacity: 0,
                        duration: isDesktop ? 0.46 : 0.38,
                        stagger: { each: isDesktop ? 0.055 : 0.04, ease: 'power2.out' },
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: serviceStrip,
                            start: 'top 92%',
                            once: true,
                        },
                    });
                }
            }

            // 3. Grid produk editorial beranda: ScrollTrigger.batch per baris (non-uniform stagger, capped)
            const homeCards = gsap.utils.toArray('[data-product-grid] [data-product-card]');
            if (homeCards.length) {
                gsap.set(homeCards, { opacity: 0, y: isDesktop ? 16 : 10 });
                ScrollTrigger.batch(homeCards, {
                    interval: 0.08,
                    batchMax: isDesktop ? 4 : 2,
                    start: 'top 90%',
                    once: true,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            opacity: 1,
                            y: 0,
                            duration: isDesktop ? 0.48 : 0.38,
                            stagger: { each: isDesktop ? 0.055 : 0.04, ease: 'power2.out' },
                            ease: 'power3.out',
                            overwrite: true,
                            clearProps: 'transform,opacity',
                        });
                    },
                });
            }

            return () => {
                stopNavbar();
                stopCountdowns();
                stopHeroBg();
                stopSpotlight();
            };
        }
    );
}

function attachLivewireHooks() {
    if (livewireHooked || !window.Livewire?.hook) return;
    livewireHooked = true;
    window.Livewire.hook('commit', ({ succeed }) => {
        succeed(() => {
            scheduleScrollTriggerRefresh();
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        () => {
            attachLivewireHooks();
            if (!mounted) mountHeritageMotion();
        },
        { once: true }
    );
} else {
    attachLivewireHooks();
    if (!mounted) mountHeritageMotion();
}

document.addEventListener('livewire:init', attachLivewireHooks);

document.addEventListener('livewire:navigating', () => {
    isNavigating = true;
    unmountHeritageMotion();
});

document.addEventListener('livewire:navigated', () => {
    attachLivewireHooks();
    if (isNavigating || !mounted) {
        isNavigating = false;
        mountHeritageMotion();
    }
});

window.addEventListener('beforeunload', unmountHeritageMotion);
