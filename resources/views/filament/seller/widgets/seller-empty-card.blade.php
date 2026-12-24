<x-filament-widgets::widget>
    <div class="kopdes-panel kopdes-empty-card">
        <div>
            <h3 class="kopdes-panel-title">{{ $title }}</h3>
            <p class="kopdes-panel-sub" style="margin-top: 6px;">{{ $message }}</p>
        </div>

        <a href="{{ $ctaUrl }}" class="kopdes-btn kopdes-btn-primary">
            {{ $ctaLabel }}
        </a>
    </div>
</x-filament-widgets::widget>
