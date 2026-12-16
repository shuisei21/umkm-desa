<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}KOPDES Pasar UMKM Desa</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kopdes.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'] },
                        colors: {
                            earth: {
                                50: '#FAF6F0',
                                100: '#F2E9DC',
                                200: '#E5D3B8',
                                300: '#D3B68D',
                                500: '#A67C52',
                                700: '#6F4E37',
                                800: '#533825',
                                900: '#3A2518',
                            },
                            leaf: {
                                50: '#EFF7F1',
                                100: '#D9ECDF',
                                600: '#2E6F40',
                                700: '#235732',
                                800: '#1B4326',
                            },
                        }
                    }
                }
            }
        </script>
    @endif
    @livewireStyles
</head>
<body class="bg-[#FAF6F0] text-[#3A2518] font-sans antialiased min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#E5D3B8]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-lg text-[#1B4D2E] tracking-tight">
                <img src="{{ asset('images/logo-kopdes.png') }}" alt="Logo KOPDES" class="h-10 w-auto object-contain">
                <span class="hidden sm:inline">Pasar UMKM Desa</span>
                <span class="sm:hidden text-base">UMKM Desa</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-[#533825]">
                <a href="{{ route('home') }}" class="hover:text-[#2E6F40] transition">Beranda</a>
                <a href="{{ route('catalog') }}" class="hover:text-[#2E6F40] transition">Katalog Produk</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-[#2E6F40] transition">Pesanan Saya</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('cart') }}" class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#F2E9DC] hover:bg-[#E5D3B8] text-[#533825] text-sm font-semibold transition" aria-label="Keranjang Belanja">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                </a>

                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="/admin" class="px-3 py-2 rounded-xl bg-[#2E6F40] text-white text-sm font-semibold hover:bg-[#235732] transition">Admin</a>
                    @elseif(auth()->user()->hasRole('penjual'))
                        <a href="/penjual" class="px-3 py-2 rounded-xl bg-[#B45309] text-white text-sm font-semibold hover:bg-[#92400E] transition">Toko Saya</a>
                    @endif

                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl bg-[#F2E9DC] hover:bg-[#E5D3B8] text-[#533825] transition" aria-label="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ auth()->user()->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl border border-[#D3B68D] text-[#533825] text-sm font-semibold hover:bg-[#F2E9DC] transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl border border-[#2E6F40] text-[#2E6F40] text-sm font-semibold hover:bg-[#EFF7F1] transition">Masuk</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex px-3.5 py-2 rounded-xl bg-[#2E6F40] text-white text-sm font-semibold hover:bg-[#235732] transition">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-4 w-full">
            <div class="rounded-xl bg-[#EFF7F1] border border-[#2E6F40]/30 text-[#1B4326] px-4 py-3 text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-4 w-full">
            <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 bg-[#3A2518] text-[#F2E9DC]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-3 gap-8 text-sm">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2.5 bg-white rounded-xl px-3 py-1.5 shadow-xs">
                    <img src="{{ asset('images/logo-kopdes.png') }}" alt="Logo KOPDES" class="h-9 w-auto object-contain">
                    <span class="font-extrabold text-sm text-[#1B4D2E]">Pasar UMKM Desa</span>
                </div>
                <p class="text-[#E5D3B8]/90 leading-relaxed">
                    Platform jual-beli produk lokal unggulan karya warga desa — mulai dari kuliner tradisional, kerajinan tangan, hingga hasil pertanian segar.
                </p>
            </div>
            <div>
                <h4 class="font-bold text-white mb-2">Navigasi</h4>
                <ul class="space-y-1.5 text-[#E5D3B8]">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-white">Katalog Produk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">Daftar Jadi Penjual UMKM</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white mb-2">Akses Panel</h4>
                <ul class="space-y-1.5 text-[#E5D3B8]">
                    <li><a href="/penjual" class="hover:text-white">Panel Penjual UMKM</a></li>
                    <li><a href="/admin" class="hover:text-white">Panel Admin Desa</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-[#E5D3B8]/80">
            &copy; {{ date('Y') }} Pasar UMKM Desa. Dukung produk lokal desa.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
