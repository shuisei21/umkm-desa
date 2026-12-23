<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}KOPDES Pasar UMKM Desa</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kopdes.png') }}">

    {{-- Preload & load Heritage Editorial fonts (Fraunces display serif + Instrument Sans body) --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=fraunces:ital,wght@0,400;0,500;0,600;1,400;1,500|instrument-sans:400,500,600,700&display=swap">
    <link href="https://fonts.bunny.net/css?family=fraunces:ital,wght@0,400;0,500;0,600;1,400;1,500|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            display: ['Fraunces', 'Georgia', 'serif'],
                            sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                        colors: {
                            forest: '#0E1F16',
                            'forest-soft': '#162B20',
                            leaf: '#2F5D3A',
                            cream: '#F5EEDF',
                            ivory: '#FBF7EE',
                            turmeric: '#D9A441',
                            'turmeric-deep': '#C38F2C',
                            terracotta: '#B5532F',
                            ink: '#1B1A17',
                        }
                    }
                }
            }
        </script>
        <style>
            :root {
                --he-forest: #0E1F16;
                --he-forest-soft: #162B20;
                --he-leaf: #2F5D3A;
                --he-cream: #F5EEDF;
                --he-ivory: #FBF7EE;
                --he-turmeric: #D9A441;
                --he-turmeric-deep: #C38F2C;
                --he-terracotta: #B5532F;
                --he-ink: #1B1A17;
                --he-line: rgba(27, 26, 23, 0.12);
                --he-line-strong: rgba(27, 26, 23, 0.22);
                --he-line-light: rgba(245, 238, 223, 0.16);
                --he-radius-card: 14px;
                --he-radius-btn: 10px;
                --he-shadow-soft: 0 2px 6px rgba(27, 26, 23, 0.04), 0 18px 40px -22px rgba(27, 26, 23, 0.16);
                --he-shadow-lift: 0 4px 12px rgba(27, 26, 23, 0.06), 0 24px 48px -20px rgba(27, 26, 23, 0.22);
            }
            html, body { background: #F5EEDF; color: #1B1A17; font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; letter-spacing: 0; }
            h1, h2, h3, .font-display { font-family: 'Fraunces', Georgia, serif; text-wrap: balance; }
            .he-grain { position: relative; }
            .he-grain::before { content: ''; position: absolute; inset: 0; pointer-events: none; z-index: 1; opacity: 0.05; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E"); }
            .he-tenun-dark { background-image: repeating-linear-gradient(45deg, rgba(245,238,223,0.032) 0px, rgba(245,238,223,0.032) 1px, transparent 1px, transparent 18px), repeating-linear-gradient(-45deg, rgba(217,164,65,0.035) 0px, rgba(217,164,65,0.035) 1px, transparent 1px, transparent 18px); }
            .he-tenun-light { background-image: repeating-linear-gradient(45deg, rgba(27,26,23,0.028) 0px, rgba(27,26,23,0.028) 1px, transparent 1px, transparent 22px), repeating-linear-gradient(-45deg, rgba(47,93,58,0.026) 0px, rgba(47,93,58,0.026) 1px, transparent 1px, transparent 22px); }
            .he-arch { border-radius: 9999px 9999px 14px 14px; }
            .he-eyebrow { font-size: 0.75rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; }
            .he-tabular { font-variant-numeric: tabular-nums; }
            .he-card { background: #FBF7EE; border-radius: 14px; box-shadow: var(--he-shadow-soft); border: 1px solid var(--he-line); transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s cubic-bezier(.22,1,.36,1); }
            .he-card:hover { box-shadow: var(--he-shadow-lift); }
            .he-underline-link { position: relative; display: inline-flex; align-items: center; padding-bottom: 2px; }
            .he-underline-link::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1px; background: currentColor; transform: scaleX(0); transform-origin: left center; transition: transform .32s cubic-bezier(.22,1,.36,1); }
            .he-underline-link:hover::after, .he-underline-link:focus-visible::after { transform: scaleX(1); }
            .he-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; min-height: 44px; padding: .65rem 1.35rem; border-radius: 10px; font-size: .875rem; font-weight: 600; transition: all .25s ease; text-decoration: none; cursor: pointer; }
            .he-btn-primary { background: #D9A441; color: #0E1F16; border: 1px solid #D9A441; }
            .he-btn-primary:hover { background: #C38F2C; border-color: #C38F2C; }
            .he-btn-forest { background: #0E1F16; color: #F5EEDF; border: 1px solid #0E1F16; }
            .he-btn-forest:hover { background: #2F5D3A; border-color: #2F5D3A; }
            .he-btn-outline-light { background: transparent; color: #F5EEDF; border: 1px solid rgba(245,238,223,.38); }
            .he-btn-outline-light:hover { border-color: #F5EEDF; background: rgba(245,238,223,.08); }
            .he-btn-outline-dark { background: transparent; color: #1B1A17; border: 1px solid rgba(27,26,23,.22); }
            .he-btn-outline-dark:hover { border-color: #0E1F16; color: #0E1F16; }
            .he-marquee-track { display: flex; width: max-content; animation: he-marquee 32s linear infinite; }
            .he-marquee:hover .he-marquee-track { animation-play-state: paused; }
            @keyframes he-marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
            .he-no-scrollbar::-webkit-scrollbar { display: none; }
            .he-no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
            :focus-visible { outline: 2px solid #D9A441; outline-offset: 3px; }
        </style>
    @endif
    @livewireStyles
</head>
@php
    $isHome = request()->routeIs('home');
    $cartCount = 0;
    try {
        $cartQuery = auth()->check()
            ? \App\Models\Cart::where('user_id', auth()->id())->first()
            : \App\Models\Cart::where('session_id', session()->getId())->first();
        $cartCount = $cartQuery ? (int) $cartQuery->items()->sum('quantity') : 0;
    } catch (\Throwable $e) {
        $cartCount = 0;
    }
@endphp
<body class="bg-[#F5EEDF] text-[#1B1A17] font-sans antialiased min-h-screen flex flex-col overflow-x-hidden">
    {{-- Navbar: transparent over home hero, cream + subtle blur on scroll --}}
    <header
        x-data="{ scrolled: {{ $isHome ? 'false' : 'true' }}, open: false }"
        x-init="if ({{ $isHome ? 'true' : 'false' }}) { const check = () => scrolled = window.scrollY > 36; check(); window.addEventListener('scroll', check, { passive: true }); }"
        :class="scrolled
            ? 'bg-[#F5EEDF]/92 backdrop-blur-md border-b border-[rgba(27,26,23,0.12)] text-[#1B1A17]'
            : 'bg-transparent border-b border-transparent text-[#F5EEDF]'"
        class="fixed inset-x-0 top-0 z-50 transition-colors duration-300"
    >
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-18 sm:h-20 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px] shrink-0">
                <span class="inline-flex items-center justify-center rounded-[10px] bg-[#FBF7EE] px-2 py-1 shadow-xs ring-1 ring-black/5">
                    <img src="{{ asset('images/logo-kopdes.png') }}" alt="Logo KOPDES" class="h-7 w-auto object-contain">
                </span>
                <span class="font-display text-lg sm:text-xl font-medium leading-none tracking-normal">
                    Pasar UMKM Desa
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="he-underline-link min-h-[44px]">Beranda</a>
                <a href="{{ route('catalog') }}" class="he-underline-link min-h-[44px]">Katalog Produk</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="he-underline-link min-h-[44px]">Pesanan Saya</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-4">
                {{-- Keranjang = ikon + badge --}}
                <a href="{{ route('cart') }}"
                   aria-label="Keranjang Belanja ({{ $cartCount }} item)"
                   class="relative inline-flex items-center justify-center w-11 h-11 rounded-full transition"
                   :class="scrolled ? 'hover:bg-[#1B1A17]/8' : 'hover:bg-[#F5EEDF]/12'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                    </svg>
                    @if($cartCount > 0)
                        <span class="he-tabular absolute top-1.5 right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#D9A441] text-[#0E1F16] text-[10px] font-bold flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="/admin"
                           class="hidden sm:inline-flex items-center min-h-[44px] px-4 rounded-[10px] text-sm font-semibold transition"
                           :class="scrolled ? 'bg-[#0E1F16] text-[#F5EEDF] hover:bg-[#2F5D3A]' : 'bg-[#D9A441] text-[#0E1F16] hover:bg-[#C38F2C]'">
                            Admin
                        </a>
                    @elseif(auth()->user()->hasRole('penjual'))
                        <a href="/penjual"
                           class="hidden sm:inline-flex items-center min-h-[44px] px-4 rounded-[10px] text-sm font-semibold transition"
                           :class="scrolled ? 'bg-[#0E1F16] text-[#F5EEDF] hover:bg-[#2F5D3A]' : 'bg-[#D9A441] text-[#0E1F16] hover:bg-[#C38F2C]'">
                            Toko Saya
                        </a>
                    @endif

                    <a href="{{ route('notifications.index') }}"
                       aria-label="Notifikasi"
                       class="relative inline-flex items-center justify-center w-11 h-11 rounded-full transition"
                       :class="scrolled ? 'hover:bg-[#1B1A17]/8' : 'hover:bg-[#F5EEDF]/12'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                        </svg>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                            <span class="he-tabular absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-[#B5532F] text-[#FBF7EE] text-[10px] font-bold flex items-center justify-center">
                                {{ auth()->user()->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="he-underline-link min-h-[44px] text-sm font-medium cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    {{-- "Masuk" teks, "Daftar" tombol solid --}}
                    <a href="{{ route('login') }}" class="he-underline-link min-h-[44px] px-1 text-sm font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] text-sm font-semibold transition"
                       :class="scrolled ? 'bg-[#0E1F16] text-[#F5EEDF] hover:bg-[#2F5D3A]' : 'bg-[#D9A441] text-[#0E1F16] hover:bg-[#C38F2C]'">
                        Daftar
                    </a>
                @endauth

                {{-- Mobile Menu Toggle --}}
                <button type="button" @click="open = !open" aria-label="Buka Menu"
                        class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-full transition"
                        :class="scrolled ? 'hover:bg-[#1B1A17]/8' : 'hover:bg-[#F5EEDF]/12'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 16.5h16.5"/>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="open" x-transition.opacity class="md:hidden bg-[#F5EEDF] text-[#1B1A17] border-b border-[rgba(27,26,23,0.12)] px-5 py-4 space-y-1">
            <a href="{{ route('home') }}" class="block py-3 text-sm font-medium border-b border-[rgba(27,26,23,0.08)]">Beranda</a>
            <a href="{{ route('catalog') }}" class="block py-3 text-sm font-medium border-b border-[rgba(27,26,23,0.08)]">Katalog Produk</a>
            @auth
                <a href="{{ route('orders.index') }}" class="block py-3 text-sm font-medium border-b border-[rgba(27,26,23,0.08)]">Pesanan Saya</a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="/admin" class="block py-3 text-sm font-semibold text-[#2F5D3A] border-b border-[rgba(27,26,23,0.08)]">Panel Admin</a>
                @elseif(auth()->user()->hasRole('penjual'))
                    <a href="/penjual" class="block py-3 text-sm font-semibold text-[#2F5D3A] border-b border-[rgba(27,26,23,0.08)]">Toko Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,0.2)] text-sm font-semibold">Keluar</button>
                </form>
            @else
                <div class="pt-3 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="he-btn he-btn-outline-dark">Masuk</a>
                    <a href="{{ route('register') }}" class="he-btn he-btn-forest">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    {{-- Spacer on inner pages so fixed navbar doesn't overlap content --}}
    @if(! $isHome)
        <div class="h-18 sm:h-20 shrink-0"></div>
    @endif

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-5 sm:px-8 mt-4 w-full {{ $isHome ? 'fixed top-20 inset-x-0 z-40' : '' }}">
            <div class="rounded-[12px] bg-[#FBF7EE] border border-[#2F5D3A]/30 text-[#0E1F16] px-4 py-3 text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-5 sm:px-8 mt-4 w-full {{ $isHome ? 'fixed top-20 inset-x-0 z-40' : '' }}">
            <div class="rounded-[12px] bg-[#FBF7EE] border border-[#B5532F]/40 text-[#8E3C1E] px-4 py-3 text-sm font-medium shadow-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Editorial Footer (#0E1F16 + grain + thin tenun) --}}
    <footer class="mt-20 bg-[#0E1F16] text-[#F5EEDF] he-grain he-tenun-dark overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 py-14 sm:py-16 grid grid-cols-1 md:grid-cols-12 gap-10 text-sm">
            <div class="md:col-span-5 space-y-4">
                <div class="inline-flex items-center gap-3 rounded-[12px] bg-[#FBF7EE] px-3 py-1.5">
                    <img src="{{ asset('images/logo-kopdes.png') }}" alt="Logo KOPDES" class="h-8 w-auto object-contain">
                    <span class="font-display text-base font-medium text-[#0E1F16]">Pasar UMKM Desa</span>
                </div>
                <p class="text-[#F5EEDF]/75 leading-relaxed max-w-sm">
                    Platform jual-beli produk lokal unggulan karya warga desa — mulai dari kuliner tradisional, kerajinan tangan, hingga hasil pertanian segar.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="he-eyebrow text-[#D9A441]">Navigasi</h4>
                <ul class="space-y-2 text-[#F5EEDF]/80">
                    <li><a href="{{ route('home') }}" class="he-underline-link min-h-[36px]">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}" class="he-underline-link min-h-[36px]">Katalog Produk</a></li>
                    <li><a href="{{ route('register') }}" class="he-underline-link min-h-[36px]">Daftar Jadi Penjual UMKM</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h4 class="he-eyebrow text-[#D9A441]">Akses Panel</h4>
                <ul class="space-y-2 text-[#F5EEDF]/80">
                    <li><a href="/penjual" class="he-underline-link min-h-[36px]">Panel Penjual UMKM</a></li>
                    <li><a href="/admin" class="he-underline-link min-h-[36px]">Panel Admin Desa</a></li>
                </ul>
            </div>
        </div>
        <div class="relative z-10 border-t border-[rgba(245,238,223,0.14)] py-5 text-center text-xs text-[#F5EEDF]/65">
            &copy; {{ date('Y') }} Pasar UMKM Desa (KOPDES Merah Putih). Dukung produk lokal desa.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
