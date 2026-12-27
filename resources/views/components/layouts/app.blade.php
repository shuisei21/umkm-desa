<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}KOPDES Pasar UMKM Desa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-kopdes.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=fraunces:ital,wght@0,400;0,500;0,600;1,400;1,500|instrument-sans:400,500,600,700&display=swap">
    <link href="https://fonts.bunny.net/css?family=fraunces:ital,wght@0,400;0,500;0,600;1,400;1,500|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
@php
    $isHome = request()->routeIs('home');
    $cartCount = 0;
    $unreadNotifCount = 0;
    try {
        $cartQuery = auth()->check()
            ? \App\Models\Cart::where('user_id', auth()->id())->first()
            : \App\Models\Cart::where('session_id', session()->getId())->first();
        $cartCount = $cartQuery ? (int) $cartQuery->items()->sum('quantity') : 0;
        if (auth()->check()) {
            $unreadNotifCount = (int) auth()->user()->unreadNotifications()->count();
        }
    } catch (\Throwable $e) {
        $cartCount = 0;
        $unreadNotifCount = 0;
    }
@endphp
<body class="bg-krem text-teks font-sans antialiased min-h-screen flex flex-col overflow-x-clip">
    {{-- Navbar Opsi 1: Menyatu lega di atas Hero Beranda, meluncur jadi Floating Glass Pill saat scroll --}}
    <header
        id="he-navbar"
        data-is-home="{{ $isHome ? '1' : '0' }}"
        class="fixed inset-x-0 top-0 z-50 pointer-events-none"
    >
        <div
            data-nav-pill
            class="he-pill-nav pointer-events-auto relative mx-auto flex items-center"
        >
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" data-nav-logo class="flex items-center min-h-[44px] shrink-0 rounded-full focus-visible:outline-none">
                    <x-ui.kopdes-logo size="sm" sub="Pasar UMKM Desa" :dark="true" />
                </a>

                <nav data-nav-links class="relative hidden md:flex items-center gap-1 p-1 rounded-full text-sm font-medium shrink-0" aria-label="Navigasi utama">
                    <span data-nav-indicator aria-hidden="true" class="he-pill-indicator"></span>
                    <a href="{{ route('home') }}"
                       data-nav-link
                       data-nav-active="{{ request()->routeIs('home') ? '1' : '0' }}"
                       class="relative z-10 inline-flex items-center min-h-[38px] px-4 rounded-full transition-colors duration-[var(--dur-fast)] {{ request()->routeIs('home') ? 'text-emas font-semibold' : 'text-teks-terang hover:text-emas' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog') }}"
                       data-nav-link
                       data-nav-active="{{ request()->routeIs('catalog', 'products.*') ? '1' : '0' }}"
                       class="relative z-10 inline-flex items-center min-h-[38px] px-4 rounded-full transition-colors duration-[var(--dur-fast)] {{ request()->routeIs('catalog', 'products.*') ? 'text-emas font-semibold' : 'text-teks-terang hover:text-emas' }}">
                        Katalog Produk
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}"
                           data-nav-link
                           data-nav-active="{{ request()->routeIs('orders.*') ? '1' : '0' }}"
                           class="relative z-10 inline-flex items-center min-h-[38px] px-4 rounded-full transition-colors duration-[var(--dur-fast)] {{ request()->routeIs('orders.*') ? 'text-emas font-semibold' : 'text-teks-terang hover:text-emas' }}">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('account.settings') }}"
                           data-nav-link
                           data-nav-active="{{ request()->routeIs('account.settings') ? '1' : '0' }}"
                           class="relative z-10 inline-flex items-center min-h-[38px] px-4 rounded-full transition-colors duration-[var(--dur-fast)] {{ request()->routeIs('account.settings') ? 'text-emas font-semibold' : 'text-teks-terang hover:text-emas' }}">
                            Akun Saya
                        </a>
                    @endauth
                </nav>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <a href="{{ route('cart') }}"
                       aria-label="Keranjang Belanja ({{ $cartCount }} item)"
                       class="he-pressable relative inline-flex items-center justify-center w-11 h-11 rounded-full hover:bg-hijau-lunak {{ request()->routeIs('cart') ? 'text-emas' : 'text-teks-terang' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span data-cart-badge data-cart-count="{{ $cartCount }}" class="he-tabular absolute top-1.5 right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-emas text-hijau text-[11px] font-bold flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span data-cart-count="0" class="hidden" aria-hidden="true"></span>
                        @endif
                    </a>

                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="/admin"
                               class="he-nav-cta hidden md:inline-flex items-center min-h-[40px] px-4 rounded-full text-sm font-semibold transition-colors">
                                Admin
                            </a>
                        @elseif(auth()->user()->hasRole('penjual'))
                            <a href="/penjual"
                               class="he-nav-cta hidden md:inline-flex items-center min-h-[40px] px-4 rounded-full text-sm font-semibold transition-colors">
                                Toko saya
                            </a>
                        @endif

                        <a href="{{ route('notifications.index') }}"
                           aria-label="Notifikasi"
                           class="he-pressable hidden md:inline-flex relative items-center justify-center w-10 h-10 rounded-full hover:bg-hijau-lunak text-teks-terang">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                            </svg>
                            @if($unreadNotifCount > 0)
                                <span class="he-tabular absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-terakota text-teks-terang text-[11px] font-bold flex items-center justify-center">
                                    {{ $unreadNotifCount }}
                                </span>
                            @endif
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="inline-flex items-center min-h-[40px] px-3 rounded-full text-sm font-medium text-teks-terang hover:text-emas transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:inline-flex items-center min-h-[40px] px-3.5 rounded-full text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'text-emas font-semibold' : 'text-teks-terang hover:text-emas' }}">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="he-nav-cta hidden md:inline-flex items-center justify-center min-h-[40px] px-5 rounded-full text-sm font-semibold transition-colors">
                            Daftar
                        </a>
                    @endauth

                    <button type="button" id="he-menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="he-mobile-drawer"
                            class="he-pressable md:hidden inline-flex items-center justify-center w-11 h-11 rounded-full hover:bg-hijau-lunak text-teks-terang cursor-pointer">
                        <svg id="he-icon-menu" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 16.5h16.5"/>
                        </svg>
                        <svg id="he-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Panel Menu Mobile: melayang bulat di bawah navbar --}}
        <div
            id="he-mobile-drawer"
            data-mobile-panel
            role="region"
            aria-label="Menu mobile"
            class="he-pill-mobile-panel hidden md:hidden pointer-events-auto mx-auto rounded-[24px] px-5 py-4 space-y-1"
        >
            <a href="{{ route('home') }}" class="flex items-center min-h-[44px] text-sm font-medium border-b border-[var(--garis-terang)] {{ request()->routeIs('home') ? 'text-emas font-semibold' : 'text-teks-terang' }}">Beranda</a>
            <a href="{{ route('catalog') }}" class="flex items-center min-h-[44px] text-sm font-medium border-b border-[var(--garis-terang)] {{ request()->routeIs('catalog', 'products.*') ? 'text-emas font-semibold' : 'text-teks-terang' }}">Katalog Produk</a>
            @auth
                <a href="{{ route('orders.index') }}" class="flex items-center min-h-[44px] text-sm font-medium border-b border-[var(--garis-terang)] {{ request()->routeIs('orders.*') ? 'text-emas font-semibold' : 'text-teks-terang' }}">Pesanan Saya</a>
                <a href="{{ route('account.settings') }}" class="flex items-center min-h-[44px] text-sm font-medium border-b border-[var(--garis-terang)] {{ request()->routeIs('account.settings') ? 'text-emas font-semibold' : 'text-teks-terang' }}">Akun &amp; Alamat Saya</a>
                <a href="{{ route('notifications.index') }}" class="flex items-center justify-between min-h-[44px] text-sm font-medium border-b border-[var(--garis-terang)] {{ request()->routeIs('notifications.*') ? 'text-emas font-semibold' : 'text-teks-terang' }}">
                    <span>Notifikasi</span>
                    @if($unreadNotifCount > 0)
                        <span class="he-tabular min-w-[20px] h-5 px-1.5 rounded-full bg-terakota text-teks-terang text-xs font-bold inline-flex items-center justify-center">
                            {{ $unreadNotifCount }}
                        </span>
                    @endif
                </a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="/admin" class="flex items-center min-h-[44px] text-sm font-semibold text-emas border-b border-[var(--garis-terang)]">Panel Admin</a>
                @elseif(auth()->user()->hasRole('penjual'))
                    <a href="/penjual" class="flex items-center min-h-[44px] text-sm font-semibold text-emas border-b border-[var(--garis-terang)]">Toko Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-3">
                    @csrf
                    <button type="submit" class="he-btn he-btn-outline-light w-full rounded-full">Keluar</button>
                </form>
            @else
                <div class="pt-3 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="he-btn he-btn-outline-light rounded-full">Masuk</a>
                    <a href="{{ route('register') }}" class="he-btn he-btn-primary rounded-full">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    @if(! $isHome)
        <div class="h-[96px] sm:h-[104px] shrink-0" aria-hidden="true"></div>
    @endif

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-8 mt-4 w-full {{ $isHome ? 'fixed top-24 inset-x-0 z-40 pointer-events-none' : '' }}">
            <div class="he-alert-sukses he-toast-enter pointer-events-auto rounded-[12px] px-4 py-3 text-sm font-medium" role="status">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-8 mt-4 w-full {{ $isHome ? 'fixed top-24 inset-x-0 z-40 pointer-events-none' : '' }}">
            <div class="he-alert-gagal he-toast-enter pointer-events-auto rounded-[12px] px-4 py-3 text-sm font-medium" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer: hijau tua --hijau (#132219) dengan teks terang --}}
    <footer class="mt-20 bg-hijau text-teks-terang border-t border-[var(--garis-terang)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-14 sm:py-16 grid grid-cols-1 md:grid-cols-12 gap-10 text-sm">
            <div class="md:col-span-5 space-y-4">
                <x-ui.kopdes-logo size="lg" sub="Pasar UMKM Desa" :dark="true" />
                <p class="text-[var(--teks-terang-redup)] leading-relaxed max-w-sm">
                    Platform jual-beli produk lokal unggulan karya warga desa, mulai dari makanan olahan, kerajinan tangan, hingga hasil pertanian segar.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="text-sm font-semibold text-emas">Navigasi</h4>
                <ul class="space-y-2 text-teks-terang">
                    <li><a href="{{ route('home') }}" class="he-underline-link min-h-[36px]">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}" class="he-underline-link min-h-[36px]">Katalog produk</a></li>
                    <li><a href="{{ route('register') }}" class="he-underline-link min-h-[36px]">Daftar jadi penjual UMKM</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h4 class="text-sm font-semibold text-emas">Akses panel</h4>
                <ul class="space-y-2 text-teks-terang">
                    <li><a href="/penjual" class="he-underline-link min-h-[36px]">Panel penjual UMKM</a></li>
                    <li><a href="/admin" class="he-underline-link min-h-[36px]">Panel admin desa</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[var(--garis-terang)] py-5 text-center text-xs text-[var(--teks-terang-redup)]">
            &copy; {{ date('Y') }} Pasar UMKM Desa (KOPDES Merah Putih). Dukung produk lokal desa.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
