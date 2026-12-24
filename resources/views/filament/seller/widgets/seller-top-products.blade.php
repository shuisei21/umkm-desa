<x-filament-widgets::widget>
    <div class="kopdes-panel" style="height: 100%;">
        <div class="kopdes-panel-head-row">
            <div>
                <h3 class="kopdes-panel-title">Produk Terlaris</h3>
                <p class="kopdes-panel-sub">Berdasarkan jumlah terjual di toko Anda.</p>
            </div>
            <a href="{{ $productsUrl }}" class="kopdes-panel-link">Semua Produk</a>
        </div>

        @if($topProducts->isNotEmpty())
            <div class="kopdes-list">
                @foreach($topProducts as $idx => $item)
                    <a href="{{ $item['url'] }}" class="kopdes-list-item-link">
                        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                            <span class="kopdes-rank-num">{{ $idx + 1 }}</span>
                            <div style="min-width: 0;">
                                <p class="kopdes-list-title" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $item['name'] }}
                                </p>
                                <p class="kopdes-list-meta">{{ $item['qty'] }} terjual</p>
                            </div>
                        </div>
                        <span class="kopdes-price-tabular">
                            Rp {{ number_format($item['revenue'], 0, ',', '.') }}
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="kopdes-empty-card" style="height: auto;">
                <p class="kopdes-panel-sub">
                    Belum ada produk terjual. Pastikan foto dan harga produk Anda sudah lengkap.
                </p>
                <a href="{{ $productsUrl }}" class="kopdes-btn kopdes-btn-primary">
                    Kelola Produk
                </a>
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
