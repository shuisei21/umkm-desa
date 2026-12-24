<x-filament-widgets::widget>
    <div class="kopdes-hero">
        <div class="kopdes-hero-inner">
            <div>
                <p class="kopdes-hero-date">Panel Admin Desa — {{ $todayLabel }}</p>
                <h2 class="kopdes-hero-title">Selamat Datang, {{ $adminName }}</h2>
                <p class="kopdes-hero-desc">
                    Kelola verifikasi toko UMKM, katalog produk, etalase musiman, transaksi desa, dan keamanan akun pengguna dari satu tempat.
                </p>
            </div>

            <div class="kopdes-hero-actions">
                <a href="{{ $createProductUrl }}" class="kopdes-btn kopdes-btn-primary">
                    Tambah Produk
                </a>
                <a href="{{ $shopsUrl }}" class="kopdes-btn kopdes-btn-ghost">
                    Verifikasi UMKM
                </a>
                <a href="{{ $storefrontUrl }}" target="_blank" rel="noopener" class="kopdes-btn kopdes-btn-ghost">
                    Lihat Website
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
