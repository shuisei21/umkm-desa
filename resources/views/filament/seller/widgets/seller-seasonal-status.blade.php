<x-filament-widgets::widget>
    <div class="kopdes-panel" style="height: 100%;">
        <div class="kopdes-panel-head-row">
            <div>
                <h3 class="kopdes-panel-title">Etalase Musiman Aktif</h3>
                <p class="kopdes-panel-sub">Status keikutsertaan produk Anda pada promo desa berjalan.</p>
            </div>
            <a href="{{ $submissionsUrl }}" class="kopdes-panel-link">Ajukan Produk</a>
        </div>

        @if($collections->isEmpty())
            <div class="kopdes-empty-card" style="height: auto;">
                <p class="kopdes-panel-sub">
                    Belum ada etalase musiman yang sedang aktif saat ini.
                </p>
                <a href="{{ $submissionsUrl }}" class="kopdes-btn kopdes-btn-emerald">
                    Lihat Etalase
                </a>
            </div>
        @else
            <ul class="kopdes-list">
                @foreach($collections as $col)
                    <li class="kopdes-list-item" style="align-items: flex-start;">
                        <div>
                            <p class="kopdes-list-title">{{ $col['name'] }}</p>
                            <p class="kopdes-list-meta">Berakhir {{ $col['endsLabel'] }}</p>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end;">
                            @if($col['approvedCount'] > 0)
                                <span class="kopdes-badge kopdes-badge-emerald">{{ $col['approvedCount'] }} tayang</span>
                            @endif
                            @if($col['pendingCount'] > 0)
                                <span class="kopdes-badge kopdes-badge-amber">{{ $col['pendingCount'] }} menunggu</span>
                            @endif
                            @if($col['rejectedCount'] > 0)
                                <span class="kopdes-badge kopdes-badge-red">{{ $col['rejectedCount'] }} ditolak</span>
                            @endif
                            @if($col['totalSubmitted'] === 0)
                                <span class="kopdes-badge kopdes-badge-sky">Belum ikut</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-filament-widgets::widget>
