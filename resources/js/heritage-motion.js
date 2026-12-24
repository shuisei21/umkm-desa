import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let ctx = null;
let countdownTimer = null;
let cleanupHeroBg = null;
let cleanupSpotlight = null;
let cleanupNavbar = null;
let heroBgToken = 0;

function initHeroSpotlight() {
    if (cleanupSpotlight) {
        cleanupSpotlight();
        cleanupSpotlight = null;
    }

    const root = document.querySelector('[data-hero-spotlight]');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('[data-spotlight-slide]'));
    const dots = Array.from(root.querySelectorAll('[data-spotlight-dot]'));
    if (slides.length <= 1) return;

    let current = 0;
    let paused = false;
    let intervalId = null;

    const show = (nextIndex) => {
        current = (nextIndex + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('z-10', active);
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('z-0', !active);
            slide.classList.toggle('pointer-events-none', !active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            slide.setAttribute('tabindex', active ? '0' : '-1');
        });
        dots.forEach((dot, i) => {
            const active = i === current;
            dot.setAttribute('aria-pressed', active ? 'true' : 'false');
            const pill = dot.querySelector('[data-dot-pill]');
            if (pill) {
                pill.classList.toggle('bg-emas', active);
                pill.classList.toggle('opacity-100', active);
                pill.classList.toggle('bg-teks-terang', !active);
                pill.classList.toggle('opacity-35', !active);
            }
        });
    };

    const startTimer = () => {
        if (prefersReducedMotion() || intervalId) return;
        intervalId = setInterval(() => {
            if (!paused && !document.hidden) {
                show(current + 1);
            }
        }, 6000);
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
        if (!root.contains(e.relatedTarget)) {
            paused = false;
        }
    };

    const dotHandlers = dots.map((dot, idx) => {
        const handler = () => {
            show(idx);
            stopTimer();
            startTimer();
        };
        dot.addEventListener('click', handler);
        return () => dot.removeEventListener('click', handler);
    });

    root.addEventListener('mouseenter', onEnter);
    root.addEventListener('mouseleave', onLeave);
    root.addEventListener('focusin', onFocusIn);
    root.addEventListener('focusout', onFocusOut);

    startTimer();

    cleanupSpotlight = () => {
        stopTimer();
        root.removeEventListener('mouseenter', onEnter);
        root.removeEventListener('mouseleave', onLeave);
        root.removeEventListener('focusin', onFocusIn);
        root.removeEventListener('focusout', onFocusOut);
        dotHandlers.forEach((off) => off());
    };
}

function initHeroTerraceBg() {
    const myToken = ++heroBgToken;
    if (cleanupHeroBg) {
        cleanupHeroBg();
        cleanupHeroBg = null;
    }

    const slot = document.querySelector('[data-hero-terrace-bg]');
    if (!slot || prefersReducedMotion()) return;

    const boot = () => {
        if (myToken !== heroBgToken) return;
        import('./hero-terrace-bg.js')
            .then(({ mountHeroTerraceBg }) => {
                if (myToken !== heroBgToken || !document.body.contains(slot)) return;
                if (cleanupHeroBg) {
                    cleanupHeroBg();
                    cleanupHeroBg = null;
                }
                cleanupHeroBg = mountHeroTerraceBg(slot);
            })
            .catch(() => {
                // Static tonal fallback tetap tampil bila WebGL/chunk gagal
            });
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(boot, { timeout: 900 });
    } else {
        setTimeout(boot, 180);
    }
}

function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function initNavbar() {
    if (cleanupNavbar) {
        cleanupNavbar();
        cleanupNavbar = null;
    }

    const header = document.getElementById('he-navbar');
    const pill = header?.querySelector('[data-nav-pill]');
    if (!header || !pill) return;

    const cleanups = [];
    const reduced = prefersReducedMotion();

    // Elemen untuk perilaku menyusut menjadi lingkaran 56px saat scroll turun
    const fadeItems = Array.from(pill.querySelectorAll('[data-nav-fade]'));
    const collapsedLogoBtn = pill.querySelector('[data-nav-collapsed-logo]');
    const fullLogoLink = pill.querySelector('[data-nav-logo]');

    let isCollapsed = false;
    let isHovering = false;
    let isFocusedInside = false;
    let isMobileOpen = false;
    let lastScrollY = window.scrollY;
    let scrollStopTimer = null;
    let morphTl = null;
    let syncActiveIndicator = () => {};

    const getExpandedWidth = () => {
        const style = window.getComputedStyle(header);
        const padX = (parseFloat(style.paddingLeft) || 0) + (parseFloat(style.paddingRight) || 0);
        return Math.min(1216, Math.max(280, header.clientWidth - padX));
    };

    const getExpandedHeight = () => {
        const isSm = window.innerWidth >= 640;
        const scrolled = window.scrollY > 36;
        if (scrolled) return isSm ? 56 : 52;
        return isSm ? 68 : 62;
    };

    const getExpandedPadX = () => (window.innerWidth >= 640 ? 20 : 14);

    const collapsePill = () => {
        if (reduced || isCollapsed || isHovering || isFocusedInside || isMobileOpen) return;
        isCollapsed = true;

        if (morphTl) {
            morphTl.kill();
            morphTl = null;
        }

        const currentRect = pill.getBoundingClientRect();
        gsap.set(pill, { width: currentRect.width, height: currentRect.height });
        pill.classList.add('is-collapsed');

        if (collapsedLogoBtn) {
            collapsedLogoBtn.style.pointerEvents = 'auto';
            collapsedLogoBtn.setAttribute('tabindex', '0');
        }
        fadeItems.forEach((el) => {
            el.style.pointerEvents = 'none';
        });

        morphTl = gsap.timeline({
            defaults: { ease: 'power3.out' },
            onComplete: () => {
                morphTl = null;
            },
        });

        morphTl
            .to(fadeItems, { opacity: 0, duration: 0.16, overwrite: 'auto' }, 0)
            .to(
                pill,
                {
                    width: 56,
                    height: 56,
                    paddingLeft: 0,
                    paddingRight: 0,
                    duration: 0.35,
                    ease: 'power3.out',
                    overwrite: 'auto',
                },
                0.02
            );

        if (collapsedLogoBtn) {
            morphTl.fromTo(
                collapsedLogoBtn,
                { opacity: 0, scale: 0.82 },
                { opacity: 1, scale: 1, duration: 0.24, ease: 'power3.out', overwrite: 'auto' },
                0.12
            );
        }
    };

    const expandPill = () => {
        if (!isCollapsed) return;
        isCollapsed = false;

        if (scrollStopTimer) {
            clearTimeout(scrollStopTimer);
            scrollStopTimer = null;
        }

        if (morphTl) {
            morphTl.kill();
            morphTl = null;
        }

        const targetWidth = getExpandedWidth();
        const targetHeight = getExpandedHeight();
        const targetPadX = getExpandedPadX();

        if (collapsedLogoBtn) {
            collapsedLogoBtn.style.pointerEvents = 'none';
            collapsedLogoBtn.setAttribute('tabindex', '-1');
        }

        if (reduced) {
            pill.classList.remove('is-collapsed');
            gsap.set(pill, { clearProps: 'width,height,paddingLeft,paddingRight' });
            gsap.set(fadeItems, { clearProps: 'opacity,transform,pointerEvents' });
            if (collapsedLogoBtn) gsap.set(collapsedLogoBtn, { opacity: 0, clearProps: 'transform' });
            syncActiveIndicator(true);
            return;
        }

        morphTl = gsap.timeline({
            defaults: { ease: 'power3.out' },
            onComplete: () => {
                pill.classList.remove('is-collapsed');
                gsap.set(pill, { clearProps: 'width,height,paddingLeft,paddingRight' });
                gsap.set(fadeItems, { clearProps: 'opacity,transform,pointerEvents' });
                syncActiveIndicator(true);
                morphTl = null;
            },
        });

        if (collapsedLogoBtn) {
            morphTl.to(collapsedLogoBtn, { opacity: 0, scale: 0.85, duration: 0.14, overwrite: 'auto' }, 0);
        }

        morphTl
            .to(
                pill,
                {
                    width: targetWidth,
                    height: targetHeight,
                    paddingLeft: targetPadX,
                    paddingRight: targetPadX,
                    duration: 0.35,
                    ease: 'power3.out',
                    overwrite: 'auto',
                },
                0.02
            )
            .fromTo(
                fadeItems,
                { opacity: 0, y: 4 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.24,
                    stagger: 0.035,
                    ease: 'power3.out',
                    overwrite: 'auto',
                },
                0.13
            );
    };

    // Klik/ketuk logo saat mengecil membuka pill, bukan pindah halaman
    if (collapsedLogoBtn) {
        const onCollapsedClick = (e) => {
            e.preventDefault();
            e.stopPropagation();
            expandPill();
        };
        collapsedLogoBtn.addEventListener('click', onCollapsedClick);
        cleanups.push(() => collapsedLogoBtn.removeEventListener('click', onCollapsedClick));
    }
    if (fullLogoLink) {
        const onFullLogoClick = (e) => {
            if (isCollapsed) {
                e.preventDefault();
                expandPill();
            }
        };
        fullLogoLink.addEventListener('click', onFullLogoClick);
        cleanups.push(() => fullLogoLink.removeEventListener('click', onFullLogoClick));
    }

    // Pengecualian hover & fokus keyboard di dalam navbar
    const onHeaderEnter = () => {
        isHovering = true;
        if (isCollapsed) expandPill();
    };
    const onHeaderLeave = () => {
        isHovering = false;
    };
    const onHeaderFocusIn = () => {
        isFocusedInside = true;
        if (isCollapsed) expandPill();
    };
    const onHeaderFocusOut = (e) => {
        if (!header.contains(e.relatedTarget)) {
            isFocusedInside = false;
        }
    };
    header.addEventListener('pointerenter', onHeaderEnter);
    header.addEventListener('pointerleave', onHeaderLeave);
    header.addEventListener('focusin', onHeaderFocusIn);
    header.addEventListener('focusout', onHeaderFocusOut);
    cleanups.push(() => {
        header.removeEventListener('pointerenter', onHeaderEnter);
        header.removeEventListener('pointerleave', onHeaderLeave);
        header.removeEventListener('focusin', onHeaderFocusIn);
        header.removeEventListener('focusout', onHeaderFocusOut);
    });

    // 1. Scroll handler: shrink + collapse ke lingkaran 56px saat scroll turun, buka lagi 400ms setelah berhenti / scroll naik / paling atas
    const updateScroll = () => {
        const currentY = Math.max(0, window.scrollY);
        pill.classList.toggle('is-scrolled', currentY > 36);

        if (reduced) {
            lastScrollY = currentY;
            return;
        }

        // Posisi paling atas -> langsung tampil penuh
        if (currentY <= 36) {
            if (scrollStopTimer) {
                clearTimeout(scrollStopTimer);
                scrollStopTimer = null;
            }
            expandPill();
            lastScrollY = currentY;
            return;
        }

        const delta = currentY - lastScrollY;

        // Abaikan gerakan scroll sangat kecil (< 10px) agar tidak berkedip
        if (Math.abs(delta) < 10) {
            return;
        }

        lastScrollY = currentY;

        if (delta > 0) {
            // Scroll turun -> menyusut ke lingkaran 56px, lalu melebar kembali 400ms setelah berhenti
            if (scrollStopTimer) {
                clearTimeout(scrollStopTimer);
            }
            collapsePill();
            scrollStopTimer = setTimeout(() => {
                scrollStopTimer = null;
                expandPill();
            }, 400);
        } else {
            // Scroll ke atas -> langsung tampil penuh
            if (scrollStopTimer) {
                clearTimeout(scrollStopTimer);
                scrollStopTimer = null;
            }
            expandPill();
        }
    };
    updateScroll();
    window.addEventListener('scroll', updateScroll, { passive: true });
    cleanups.push(() => {
        window.removeEventListener('scroll', updateScroll);
        if (scrollStopTimer) clearTimeout(scrollStopTimer);
        if (morphTl) morphTl.kill();
    });

    // 2. Sliding indicator di belakang menu aktif (mengikuti hover & focus keyboard, kembali ke aktif)
    const navContainer = header.querySelector('[data-nav-links]');
    const indicator = navContainer?.querySelector('[data-nav-indicator]');
    const navLinks = navContainer ? Array.from(navContainer.querySelectorAll('[data-nav-link]')) : [];
    const activeLink = navLinks.find((el) => el.dataset.navActive === '1') || null;

    if (navContainer && indicator && navLinks.length > 0) {
        const moveIndicator = (target, instant = false) => {
            if (!target) {
                if (instant || reduced) {
                    gsap.set(indicator, { opacity: 0 });
                } else {
                    gsap.to(indicator, { opacity: 0, duration: 0.2, ease: 'power2.out', overwrite: 'auto' });
                }
                return;
            }
            const x = target.offsetLeft;
            const width = target.offsetWidth;
            if (instant || reduced) {
                gsap.set(indicator, { x, width, opacity: 1 });
            } else {
                gsap.to(indicator, {
                    x,
                    width,
                    opacity: 1,
                    duration: 0.3,
                    ease: 'power3.out',
                    overwrite: 'auto',
                });
            }
        };

        syncActiveIndicator = (instant = true) => moveIndicator(activeLink, instant);
        moveIndicator(activeLink, true);

        navLinks.forEach((link) => {
            const onEnter = () => moveIndicator(link, false);
            const onFocus = () => moveIndicator(link, false);
            link.addEventListener('mouseenter', onEnter);
            link.addEventListener('focus', onFocus);
            cleanups.push(() => {
                link.removeEventListener('mouseenter', onEnter);
                link.removeEventListener('focus', onFocus);
            });
        });

        const onNavLeave = () => moveIndicator(activeLink, false);
        const onNavFocusOut = (e) => {
            if (!navContainer.contains(e.relatedTarget)) {
                moveIndicator(activeLink, false);
            }
        };
        const onResize = () => {
            if (!isCollapsed) {
                gsap.set(pill, { clearProps: 'width,height,paddingLeft,paddingRight' });
                moveIndicator(activeLink, true);
            }
        };

        navContainer.addEventListener('mouseleave', onNavLeave);
        navContainer.addEventListener('focusout', onNavFocusOut);
        window.addEventListener('resize', onResize, { passive: true });
        cleanups.push(() => {
            navContainer.removeEventListener('mouseleave', onNavLeave);
            navContainer.removeEventListener('focusout', onNavFocusOut);
            window.removeEventListener('resize', onResize);
        });
    }

    // 3. Cart badge pulse sekali saat jumlah item keranjang bertambah
    const countNode = header.querySelector('[data-cart-count]');
    const cartBadge = header.querySelector('[data-cart-badge]');
    const pulseCartBadge = () => {
        if (!cartBadge || prefersReducedMotion()) return;
        gsap.fromTo(
            cartBadge,
            { scale: 1 },
            { scale: 1.38, duration: 0.22, ease: 'power2.out', yoyo: true, repeat: 1, clearProps: 'transform', overwrite: 'auto' }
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

    // 4. Mobile floating panel: buka/tutup via tombol, klik di luar, atau tombol Esc
    const toggle = document.getElementById('he-menu-toggle');
    const drawer = document.getElementById('he-mobile-drawer');
    const iconMenu = document.getElementById('he-icon-menu');
    const iconClose = document.getElementById('he-icon-close');

    if (toggle && drawer) {
        const openMenu = () => {
            if (isMobileOpen) return;
            isMobileOpen = true;
            if (isCollapsed) expandPill();
            drawer.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu navigasi');
            iconMenu?.classList.add('hidden');
            iconClose?.classList.remove('hidden');

            if (!prefersReducedMotion()) {
                gsap.fromTo(
                    drawer,
                    { y: -10, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.26, ease: 'power3.out', clearProps: 'transform,opacity' }
                );
            }
        };

        const closeMenu = (returnFocus = false) => {
            if (!isMobileOpen) return;
            isMobileOpen = false;
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');
            iconMenu?.classList.remove('hidden');
            iconClose?.classList.add('hidden');

            if (prefersReducedMotion()) {
                drawer.classList.add('hidden');
            } else {
                gsap.to(drawer, {
                    y: -8,
                    opacity: 0,
                    duration: 0.18,
                    ease: 'power2.in',
                    onComplete: () => {
                        if (!isMobileOpen) {
                            drawer.classList.add('hidden');
                            gsap.set(drawer, { clearProps: 'transform,opacity' });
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
            if (isMobileOpen && !header.contains(e.target)) {
                closeMenu(false);
            }
        };

        const onKeyDown = (e) => {
            if (e.key === 'Escape' && isMobileOpen) {
                closeMenu(true);
            }
        };

        toggle.addEventListener('click', onToggleClick);
        document.addEventListener('click', onDocClick);
        document.addEventListener('keydown', onKeyDown);
        cleanups.push(() => {
            toggle.removeEventListener('click', onToggleClick);
            document.removeEventListener('click', onDocClick);
            document.removeEventListener('keydown', onKeyDown);
        });
    }

    cleanupNavbar = () => cleanups.forEach((fn) => fn());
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
    initHeroTerraceBg();
    initHeroSpotlight();

    if (ctx) {
        ctx.revert();
        ctx = null;
    }

    ctx = gsap.context(() => {
        const mm = gsap.matchMedia();

        // Reduced motion: pastikan semua elemen tampil instan tanpa animasi
        mm.add('(prefers-reduced-motion: reduce)', () => {
            gsap.set(
                '#he-navbar, [data-nav-pill], [data-hero-eyebrow], [data-hero-line], [data-hero-copy], [data-hero-cta], [data-hero-arch], [data-hero-float], [data-service-item], [data-product-card]',
                { clearProps: 'transform,opacity' }
            );
        });

        // Floating pill entrance (semua ukuran layar saat reduced motion tidak aktif, 0.6s)
        mm.add('(prefers-reduced-motion: no-preference)', () => {
            const navPill = document.querySelector('[data-nav-pill]');
            if (navPill) {
                gsap.from(navPill, {
                    y: -22,
                    opacity: 0,
                    duration: 0.6,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                });
            }
        });

        // Desktop: sequence hero (<1.6s), parallax <=40px, strip layanan, stagger kartu produk, cursor tilt kategori
        mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
            const heroSection = document.querySelector('[data-hero-line]')?.closest('section');

            // 1. Load hero timeline berurutan (tenang, cepat, tidak menunda LCP)
            if (heroSection) {
                const tl = gsap.timeline({
                    defaults: { ease: 'power3.out', clearProps: 'transform,opacity' },
                });

                tl.from('[data-hero-line]', { yPercent: 100, opacity: 0, duration: 0.56, stagger: 0.08 }, 0.08)
                    .from('[data-hero-copy]', { y: 12, opacity: 0, duration: 0.48 }, 0.28)
                    .from('[data-hero-cta]', { y: 10, opacity: 0, duration: 0.44 }, 0.36)
                    .from('[data-hero-float]', { y: 18, opacity: 0, duration: 0.58, stagger: 0.08, ease: 'power3.out' }, 0.24);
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

            // Subtle editorial cursor depth on hero photograph (desktop only, quickTo 60fps)
            const heroArch = document.querySelector('[data-hero-arch]');
            const heroPhoto = document.querySelector('[data-hero-photo]');
            if (heroArch && heroPhoto && heroSection) {
                const hx = gsap.quickTo(heroPhoto, 'x', { duration: 0.65, ease: 'power3.out' });
                const hy = gsap.quickTo(heroPhoto, 'y', { duration: 0.65, ease: 'power3.out' });
                const onHeroMove = (e) => {
                    const rect = heroSection.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    const ny = (e.clientY - rect.top) / rect.height - 0.5;
                    hx(-nx * 14);
                    hy(-ny * 10);
                };
                const onHeroLeave = () => {
                    hx(0);
                    hy(0);
                };
                heroSection.addEventListener('pointermove', onHeroMove, { passive: true });
                heroSection.addEventListener('pointerleave', onHeroLeave, { passive: true });
                cleanups.push(() => {
                    heroSection.removeEventListener('pointermove', onHeroMove);
                    heroSection.removeEventListener('pointerleave', onHeroLeave);
                });
            }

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
    cleanupHeroBg?.();
    cleanupSpotlight?.();
    cleanupNavbar?.();
    if (countdownTimer) clearInterval(countdownTimer);
});
