<x-filament-panels::page>
    @if(! $shop)
        <div class="kopdes-alert kopdes-alert-warning">
            Akun Anda belum memiliki profil toko UMKM.
        </div>
    @else
        <div class="kopdes-stack">
            {{-- 1. Profil Toko --}}
            <form wire:submit.prevent="saveProfile" class="kopdes-card">
                <div class="kopdes-card-header">
                    <h2 class="kopdes-card-title">1. Profil &amp; Cerita UMKM</h2>
                    <p class="kopdes-card-desc">Lengkapi identitas toko, kontak WhatsApp, lokasi pengambilan, dan cerita singkat usaha Anda.</p>
                </div>

                <div class="kopdes-grid-2">
                    <div class="kopdes-field">
                        <label class="kopdes-label">Nama Toko</label>
                        <input type="text" wire:model="name" class="kopdes-input" placeholder="Contoh: Dapur Keripik Bu Sari">
                    </div>
                    <div class="kopdes-field">
                        <label class="kopdes-label">Nama Desa</label>
                        <input type="text" wire:model="village_name" class="kopdes-input" placeholder="Contoh: Desa Sukamaju">
                    </div>
                    <div class="kopdes-field">
                        <label class="kopdes-label">Nomor WhatsApp</label>
                        <input type="text" wire:model="whatsapp_number" class="kopdes-input" placeholder="0812xxxxxxxx">
                    </div>
                    <div class="kopdes-field">
                        <label class="kopdes-label">Jam Buka / Pengambilan</label>
                        <input type="text" wire:model="opening_hours" placeholder="Senin - Sabtu, 08:00 - 17:00" class="kopdes-input">
                    </div>
                    <div class="kopdes-field kopdes-col-span-2">
                        <label class="kopdes-label">Titik Pengambilan (Ambil di Tempat)</label>
                        <input type="text" wire:model="pickup_address" class="kopdes-input" placeholder="Alamat lengkap lokasi pengambilan barang">
                    </div>
                    <div class="kopdes-field kopdes-col-span-2">
                        <label class="kopdes-label">Cerita Singkat UMKM</label>
                        <textarea rows="3" wire:model="story" class="kopdes-textarea" placeholder="Ceritakan produk unggulan dan asal mula usaha Anda..."></textarea>
                    </div>
                </div>

                <div class="kopdes-actions-row">
                    <button type="submit" class="kopdes-btn kopdes-btn-amber">
                        Simpan Profil Toko
                    </button>
                </div>
            </form>

            {{-- 2. Metode Pengantaran & Pembayaran --}}
            <form wire:submit.prevent="saveDeliveryAndPayment" class="kopdes-card">
                <div class="kopdes-card-header">
                    <h2 class="kopdes-card-title">2. Metode Pengantaran &amp; Pembayaran</h2>
                    <p class="kopdes-card-desc">Pilih layanan pengantaran dan cara pembayaran yang diterima oleh toko Anda.</p>
                </div>

                <div class="kopdes-grid-2-wide">
                    <div>
                        <p class="kopdes-subhead">Metode Pengantaran Aktif</p>
                        <div class="kopdes-check-group">
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_pickup">
                                <span>Ambil di Tempat (Tanpa Ongkir)</span>
                            </label>
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_village_courier">
                                <span>Antar Kurir Desa (Per Zona)</span>
                            </label>
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_expedition">
                                <span>Ekspedisi / Paket</span>
                            </label>
                        </div>

                        <div class="kopdes-subbox">
                            <div class="kopdes-field">
                                <label class="kopdes-label">Tarif Manual Ekspedisi (Rp)</label>
                                <input type="number" wire:model="expedition_flat_rate" class="kopdes-input" min="0" step="1000">
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="kopdes-subhead">Metode Pembayaran Diterima</p>
                        <div class="kopdes-check-group">
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_cash">
                                <span>Tunai (khusus Ambil di Tempat &amp; Kurir Desa)</span>
                            </label>
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_qris_static">
                                <span>QRIS Statis Toko (upload gambar QRIS)</span>
                            </label>
                            <label class="kopdes-checkbox-row">
                                <input type="checkbox" wire:model="enable_qris_dynamic">
                                <span>QRIS Dinamis Otomatis (Midtrans)</span>
                            </label>
                        </div>

                        <div class="kopdes-subbox">
                            <div class="kopdes-field">
                                <label class="kopdes-label">Nama Pemilik QRIS Statis</label>
                                <input type="text" wire:model="qris_account_label" placeholder="Contoh: UMKM Bu Sari" class="kopdes-input">
                            </div>
                            <div class="kopdes-field">
                                <label class="kopdes-label">Unggah Gambar QRIS Toko</label>
                                <input type="file" wire:model="qris_upload" accept="image/*" class="kopdes-file">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kopdes-actions-row">
                    <button type="submit" class="kopdes-btn kopdes-btn-emerald">
                        Simpan Pengaturan Pengantaran &amp; Pembayaran
                    </button>
                </div>
            </form>

            {{-- 3 & 4. Zona Kurir Desa & Jadwal Ambil di Tempat --}}
            <div class="kopdes-grid-2-wide">
                <div class="kopdes-card">
                    <div class="kopdes-card-header">
                        <h2 class="kopdes-card-title">3. Zona Antar Kurir Desa</h2>
                        <p class="kopdes-card-desc">Atur tarif flat pengantaran kurir desa per dusun atau wilayah.</p>
                    </div>

                    <div class="kopdes-inline-form">
                        <input type="text" wire:model="new_zone_name" placeholder="Nama Dusun / Zona" class="kopdes-input kopdes-grow">
                        <input type="number" wire:model="new_zone_fee" placeholder="Tarif (Rp)" class="kopdes-input kopdes-w-fee" min="0" step="500">
                        <button type="button" wire:click="addZone" class="kopdes-btn kopdes-btn-amber">Tambah</button>
                    </div>

                    @if($shop->deliveryZones->isNotEmpty())
                        <ul class="kopdes-list">
                            @foreach($shop->deliveryZones as $zone)
                                <li class="kopdes-list-item">
                                    <div>
                                        <p class="kopdes-list-title">{{ $zone->zone_name }}</p>
                                        <p class="kopdes-list-meta">Rp {{ number_format($zone->fee, 0, ',', '.') }}</p>
                                    </div>
                                    <button type="button" wire:click="deleteZone({{ $zone->id }})" class="kopdes-btn-danger-link">Hapus</button>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="kopdes-empty">Belum ada zona kurir desa yang ditambahkan.</div>
                    @endif
                </div>

                <div class="kopdes-card">
                    <div class="kopdes-card-header">
                        <h2 class="kopdes-card-title">4. Jadwal Ambil di Tempat</h2>
                        <p class="kopdes-card-desc">Tentukan hari dan rentang jam pengambilan pesanan di toko.</p>
                    </div>

                    <div class="kopdes-inline-form">
                        <input type="text" wire:model="new_slot_day" placeholder="Hari (mis. Senin - Sabtu)" class="kopdes-input kopdes-grow">
                        <input type="time" wire:model="new_slot_start" class="kopdes-input kopdes-w-time">
                        <input type="time" wire:model="new_slot_end" class="kopdes-input kopdes-w-time">
                        <button type="button" wire:click="addSlot" class="kopdes-btn kopdes-btn-amber">Tambah</button>
                    </div>

                    @if($shop->pickupSlots->isNotEmpty())
                        <ul class="kopdes-list">
                            @foreach($shop->pickupSlots as $slot)
                                <li class="kopdes-list-item">
                                    <span class="kopdes-list-title">{{ $slot->display_label }}</span>
                                    <button type="button" wire:click="deleteSlot({{ $slot->id }})" class="kopdes-btn-danger-link">Hapus</button>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="kopdes-empty">Belum ada jadwal ambil di tempat yang ditambahkan.</div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
