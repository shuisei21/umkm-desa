<x-filament-widgets::widget>
    <div class="kopdes-panel">
        <div class="kopdes-panel-head-row" style="margin-bottom: 0;">
            <div>
                <h3 class="kopdes-panel-title">Perlu Ditindaklanjuti</h3>
                <p class="kopdes-panel-sub">
                    @if(! $hasAnyOrders)
                        Belum ada pesanan masuk untuk toko Anda saat ini.
                    @elseif($totalUrgent === 0)
                        Semua aman. Tidak ada pesanan yang memerlukan tindakan segera.
                    @else
                        Klik kartu di bawah untuk langsung menindaklanjuti pesanan yang menunggu.
                    @endif
                </p>
            </div>

            @if(! $hasAnyOrders)
                <a href="{{ $productsUrl }}" class="kopdes-btn kopdes-btn-primary">
                    Kelola Produk
                </a>
            @endif
        </div>

        @if($hasAnyOrders)
            <div class="kopdes-queue-grid-3">
                @foreach($items as $item)
                    <a href="{{ $item['url'] }}" class="kopdes-queue-card">
                        <div class="kopdes-queue-top">
                            <p class="kopdes-queue-label">{{ $item['label'] }}</p>
                            <span class="kopdes-badge kopdes-badge-{{ $item['tone'] }}">{{ $item['count'] }}</span>
                        </div>
                        <p class="kopdes-queue-foot">
                            <span>{{ $item['hint'] }}</span>
                            <span class="kopdes-queue-link">Lihat</span>
                        </p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
