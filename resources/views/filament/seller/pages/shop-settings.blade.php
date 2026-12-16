<x-filament-panels::page>
    @if(! $shop)
        <div class="p-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
            Akun Anda belum memiliki profil toko UMKM.
        </div>
    @else
        <div class="space-y-6">
            {{-- Profil Toko --}}
            <form wire:submit.prevent="saveProfile" class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
                <h2 class="text-lg font-bold">1. Profil &amp; Cerita UMKM</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Toko</label>
                        <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Desa</label>
                        <input type="text" wire:model="village_name" class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nomor WhatsApp</label>
                        <input type="text" wire:model="whatsapp_number" class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Jam Buka / Pengambilan</label>
                        <input type="text" wire:model="opening_hours" placeholder="Senin - Sabtu, 08:00 - 17:00" class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold mb-1">Titik Pengambilan (Ambil di Tempat)</label>
                        <input type="text" wire:model="pickup_address" class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold mb-1">Cerita Singkat UMKM</label>
                        <textarea rows="3" wire:model="story" class="w-full rounded-lg border-gray-300 dark:bg-gray-800"></textarea>
                    </div>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                    Simpan Profil Toko
                </button>
            </form>

            {{-- Metode Pengantaran & Pembayaran --}}
            <form wire:submit.prevent="saveDeliveryAndPayment" class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-5">
                <h2 class="text-lg font-bold">2. Metode Pengantaran &amp; Pembayaran</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <p class="font-semibold text-sm">Metode Pengantaran Aktif:</p>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_pickup"> Ambil di Tempat (Tanpa Ongkir)</label>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_village_courier"> Antar Kurir Desa (Per Zona)</label>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_expedition"> Ekspedisi / Paket</label>
                        <div class="pl-6 space-y-2">
                            <label class="block text-xs font-semibold">Tarif Manual Ekspedisi (Rp)</label>
                            <input type="number" wire:model="expedition_flat_rate" class="w-48 rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <p class="font-semibold text-sm">Metode Pembayaran Diterima:</p>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_cash"> Tunai (khusus Ambil di Tempat &amp; Kurir Desa)</label>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_qris_static"> QRIS Statis Toko (upload gambar QRIS)</label>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="enable_qris_dynamic"> QRIS Dinamis Otomatis (Midtrans)</label>
                        <div class="space-y-2 pt-2">
                            <label class="block text-xs font-semibold">Nama Pemilik QRIS Statis</label>
                            <input type="text" wire:model="qris_account_label" placeholder="Contoh: UMKM Bu Sari" class="w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                            <label class="block text-xs font-semibold">Unggah Gambar QRIS Toko</label>
                            <input type="file" wire:model="qris_upload" accept="image/*" class="text-sm">
                        </div>
                    </div>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm">
                    Simpan Pengaturan Pengantaran &amp; Pembayaran
                </button>
            </form>

            {{-- Zona Kurir Desa & Jadwal Ambil di Tempat --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
                    <h2 class="text-lg font-bold">3. Zona Antar Kurir Desa</h2>
                    <div class="flex flex-wrap gap-2">
                        <input type="text" wire:model="new_zone_name" placeholder="Nama Dusun / Zona" class="flex-1 rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        <input type="number" wire:model="new_zone_fee" placeholder="Tarif" class="w-28 rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        <button type="button" wire:click="addZone" class="px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-bold">Tambah</button>
                    </div>
                    <ul class="divide-y text-sm">
                        @foreach($shop->deliveryZones as $zone)
                            <li class="py-2 flex items-center justify-between">
                                <span><strong>{{ $zone->zone_name }}</strong> — Rp {{ number_format($zone->fee, 0, ',', '.') }}</span>
                                <button type="button" wire:click="deleteZone({{ $zone->id }})" class="text-red-600 text-xs font-bold">Hapus</button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
                    <h2 class="text-lg font-bold">4. Jadwal Ambil di Tempat</h2>
                    <div class="flex flex-wrap gap-2">
                        <input type="text" wire:model="new_slot_day" placeholder="Hari (mis. Senin - Sabtu)" class="flex-1 rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        <input type="time" wire:model="new_slot_start" class="rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        <input type="time" wire:model="new_slot_end" class="rounded-lg border-gray-300 dark:bg-gray-800 text-sm">
                        <button type="button" wire:click="addSlot" class="px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-bold">Tambah</button>
                    </div>
                    <ul class="divide-y text-sm">
                        @foreach($shop->pickupSlots as $slot)
                            <li class="py-2 flex items-center justify-between">
                                <span>{{ $slot->display_label }}</span>
                                <button type="button" wire:click="deleteSlot({{ $slot->id }})" class="text-red-600 text-xs font-bold">Hapus</button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
