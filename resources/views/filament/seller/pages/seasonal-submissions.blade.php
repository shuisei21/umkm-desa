<x-filament-panels::page>
    <div class="kopdes-stack">
        <form wire:submit.prevent="submitProduct" class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Ajukan Produk ke Etalase Musiman Global</h2>
                <p class="kopdes-card-desc">
                    Satu produk dapat diajukan ke beberapa etalase musiman sekaligus. Produk akan tampil setelah disetujui Admin Desa.
                </p>
            </div>

            <div class="kopdes-grid-2">
                <div class="kopdes-field">
                    <label class="kopdes-label">Pilih Etalase Musiman</label>
                    <select wire:model="selectedCollectionId" class="kopdes-select">
                        <option value="">-- Pilih Etalase --</option>
                        @foreach($collections as $col)
                            <option value="{{ $col->id }}">{{ $col->name }} ({{ $col->starts_at->format('d/m') }} - {{ $col->ends_at->format('d/m/Y') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="kopdes-field">
                    <label class="kopdes-label">Pilih Produk Anda</label>
                    <select wire:model="selectedProductId" class="kopdes-select">
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="kopdes-actions-row">
                <button type="submit" class="kopdes-btn kopdes-btn-amber">
                    Ajukan Produk
                </button>
            </div>
        </form>

        <div class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Riwayat Pengajuan Produk Anda</h2>
                <p class="kopdes-card-desc">Pantau status persetujuan produk yang telah Anda ajukan ke etalase desa.</p>
            </div>

            @if($submissions->isNotEmpty())
                <ul class="kopdes-list">
                    @foreach($submissions as $sub)
                        @php
                            $badgeClass = match($sub->approval_status) {
                                'approved' => 'kopdes-badge-emerald',
                                'rejected' => 'kopdes-badge-red',
                                default => 'kopdes-badge-amber',
                            };
                            $statusLabel = match($sub->approval_status) {
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu Persetujuan',
                            };
                        @endphp
                        <li class="kopdes-list-item">
                            <div>
                                <p class="kopdes-list-title">{{ $sub->product?->name }}</p>
                                <p class="kopdes-list-meta">Etalase: {{ $sub->seasonalCollection?->name }}</p>
                            </div>
                            <span class="kopdes-badge {{ $badgeClass }}">
                                {{ $statusLabel }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="kopdes-empty">Belum ada pengajuan produk ke etalase musiman.</div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
