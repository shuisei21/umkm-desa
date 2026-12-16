<x-filament-widgets::widget>
    <div class="kopdes-panel">
        <h3 class="kopdes-panel-title">Antrean Tindakan Admin</h3>
        <p class="kopdes-panel-sub">Klik kartu untuk langsung menindaklanjuti item yang membutuhkan persetujuan atau peninjauan.</p>

        <div class="kopdes-queue-grid">
            @foreach($queues as $item)
                <a href="{{ $item['url'] }}" class="kopdes-queue-card">
                    <div class="kopdes-queue-top">
                        <p class="kopdes-queue-label">{{ $item['label'] }}</p>
                        <span class="kopdes-badge kopdes-badge-{{ $item['tone'] }}">{{ $item['count'] }}</span>
                    </div>
                    <p class="kopdes-queue-foot">
                        <span>{{ $item['hint'] }}</span>
                        <span class="kopdes-queue-arrow">&rarr;</span>
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
