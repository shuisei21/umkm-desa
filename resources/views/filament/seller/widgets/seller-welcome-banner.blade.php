<x-filament-widgets::widget>
    <div class="kopdes-hero">
        <div class="kopdes-hero-inner">
            <div class="kopdes-hero-user">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $sellerName }}" class="kopdes-avatar-md kopdes-avatar-ring-gold">
                @else
                    <span class="kopdes-avatar-md kopdes-avatar-initials kopdes-avatar-ring-gold">{{ $initials }}</span>
                @endif
                <div>
                    <p class="kopdes-hero-date">
                        {{ $shopName }}@if($villageName) — {{ $villageName }}@endif ({{ $todayLabel }})
                    </p>
                    <h2 class="kopdes-hero-title">Halo, {{ $sellerName }}</h2>
                    <p class="kopdes-hero-desc">
                        Pantau pesanan masuk, progres produksi, stok produk, dan omzet toko Anda hari ini.
                    </p>
                </div>
            </div>

            <div class="kopdes-hero-actions">
                <a href="{{ $createProductUrl }}" class="kopdes-btn kopdes-btn-primary">
                    Tambah Produk
                </a>
                <a href="{{ $pickupVerificationUrl }}" class="kopdes-btn kopdes-btn-ghost">
                    Verifikasi Pengambilan
                </a>
            </div>
        </div>
    </div>

    @if($showChecklist)
        <div class="kopdes-checklist">
            <div class="kopdes-checklist-head">
                <div>
                    <h3 class="kopdes-panel-title">Langkah Awal Toko Baru</h3>
                    <p class="kopdes-panel-sub">Selesaikan persiapan berikut agar toko Anda siap menerima pesanan.</p>
                </div>
                <span class="kopdes-badge kopdes-badge-amber">
                    {{ $completedCount }}/{{ count($checklist) }} selesai
                </span>
            </div>

            <div class="kopdes-checklist-items">
                @foreach($checklist as $step)
                    <a href="{{ $step['url'] }}" class="kopdes-check-item">
                        <div>
                            <p class="kopdes-list-title">{{ $step['label'] }}</p>
                            <p class="kopdes-list-meta">{{ $step['hint'] }}</p>
                        </div>
                        <span class="kopdes-check-dot {{ $step['done'] ? 'kopdes-check-dot-done' : 'kopdes-check-dot-todo' }}">
                            {{ $step['done'] ? '✓' : '•' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</x-filament-widgets::widget>
