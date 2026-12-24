<x-filament-widgets::widget>
    <div class="kopdes-panel" style="height: 100%;">
        <div class="kopdes-panel-head-row">
            <div>
                <h3 class="kopdes-panel-title">Stok Menipis</h3>
                <p class="kopdes-panel-sub">Produk aktif dengan sisa stok 10 unit atau kurang.</p>
            </div>
            <a href="{{ $productsUrl }}" class="kopdes-panel-link">Kelola Stok</a>
        </div>

        @if(! $hasAnyProducts)
            <div class="kopdes-empty-card" style="height: auto;">
                <p class="kopdes-panel-sub">
                    Belum ada produk di toko Anda. Tambahkan produk pertama agar bisa mulai berjualan.
                </p>
                <a href="{{ $createProductUrl }}" class="kopdes-btn kopdes-btn-primary">
                    Tambah Produk
                </a>
            </div>
        @elseif($lowStockProducts->isEmpty())
            <div class="kopdes-empty-card" style="height: auto;">
                <p class="kopdes-panel-sub">
                    Semua stok produk aktif Anda masih aman (di atas 10 unit).
                </p>
                <a href="{{ $productsUrl }}" class="kopdes-btn kopdes-btn-emerald">
                    Lihat Produk Saya
                </a>
            </div>
        @else
            <div class="kopdes-list">
                @foreach($lowStockProducts as $item)
                    <a href="{{ $item['url'] }}" class="kopdes-list-item-link">
                        <div style="min-width: 0;">
                            <p class="kopdes-list-title" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $item['name'] }}
                            </p>
                            <p class="kopdes-list-meta">Klik untuk perbarui stok</p>
                        </div>
                        <span class="kopdes-badge {{ $item['stock'] === 0 ? 'kopdes-badge-red' : 'kopdes-badge-amber' }}">
                            {{ $item['stock'] === 0 ? 'Habis' : 'Sisa ' . $item['stock'] . ' ' . $item['unit'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
