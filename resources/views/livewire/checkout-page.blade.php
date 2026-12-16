<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <a href="{{ route('cart') }}" class="text-xs font-bold text-[#2E6F40] hover:underline">&larr; Kembali ke Keranjang</a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518] mt-1">Checkout — {{ $shop->name }}</h1>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form wire:submit.prevent="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-5">
            {{-- Data Penerima --}}
            <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                <h2 class="font-extrabold text-base text-[#3A2518]">1. Data Penerima</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#533825] mb-1">Nama Penerima</label>
                        <input type="text" wire:model="recipient_name" required class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#533825] mb-1">No. WhatsApp / HP</label>
                        <input type="text" wire:model="recipient_phone" required class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm">
                    </div>
                </div>
            </section>

            {{-- Metode Penerimaan --}}
            <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                <h2 class="font-extrabold text-base text-[#3A2518]">2. Metode Pengantaran / Pengambilan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    @foreach($shop->deliveryMethods as $dm)
                        <label class="cursor-pointer rounded-xl border p-3 text-sm font-bold transition {{ $delivery_type === $dm->type->value ? 'border-[#2E6F40] bg-[#EFF7F1] text-[#1B4326]' : 'border-[#D3B68D] text-[#533825]' }}">
                            <input type="radio" wire:model.live="delivery_type" value="{{ $dm->type->value }}" class="sr-only">
                            <span>{{ $dm->type->label() }}</span>
                        </label>
                    @endforeach
                </div>

                @if($delivery_type === 'pickup')
                    <div class="p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] space-y-3 text-sm">
                        <p class="font-bold text-[#3A2518]">Lokasi Pengambilan: {{ $shop->pickup_address ?: $shop->address }}</p>
                        @if($shop->opening_hours)
                            <p class="text-xs text-[#6F4E37]">Jam Buka: {{ $shop->opening_hours }}</p>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-[#533825] mb-1">Tanggal Pengambilan</label>
                                <input type="date" wire:model="pickup_date" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm bg-white">
                            </div>
                            @if($shop->pickupSlots->isNotEmpty())
                                <div>
                                    <label class="block text-xs font-bold text-[#533825] mb-1">Jadwal / Jam</label>
                                    <select wire:model="pickup_slot_id" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm bg-white">
                                        @foreach($shop->pickupSlots as $slot)
                                            <option value="{{ $slot->id }}">{{ $slot->display_label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        <p class="text-xs text-[#2E6F40] font-semibold">Tanpa ongkir. Anda akan mendapat Kode Pengambilan setelah pesanan dibuat.</p>
                    </div>
                @elseif($delivery_type === 'village_courier')
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-[#533825] mb-1">Pilih Zona Antar Desa</label>
                            <select wire:model.live="delivery_zone_id" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2.5 text-sm bg-white">
                                @foreach($shop->deliveryZones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->zone_name }} — Rp {{ number_format($zone->fee, 0, ',', '.') }} {{ $zone->estimated_time ? "({$zone->estimated_time})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#533825] mb-1">Alamat Lengkap Pengantaran</label>
                            <textarea wire:model="shipping_address" rows="2" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm" placeholder="RT/RW, patokan rumah..."></textarea>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-[#533825] mb-1">Pilih Kurir Ekspedisi</label>
                            <select wire:model="courier_name" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2.5 text-sm bg-white">
                                <option value="JNE Reguler">JNE Reguler</option>
                                <option value="J&T Express">J&amp;T Express</option>
                                <option value="Pos Indonesia">Pos Indonesia</option>
                                <option value="SiCepat Reguler">SiCepat Reguler</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#533825] mb-1">Alamat Tujuan Ekspedisi</label>
                            <textarea wire:model="shipping_address" rows="2" class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm" placeholder="Jalan, desa/kelurahan, kecamatan, kabupaten, kode pos"></textarea>
                        </div>
                    </div>
                @endif
            </section>

            {{-- Metode Pembayaran --}}
            <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                <h2 class="font-extrabold text-base text-[#3A2518]">3. Metode Pembayaran</h2>
                <div class="space-y-2.5">
                    @foreach($availablePaymentMethods as $pm)
                        <label class="flex items-start gap-3 cursor-pointer rounded-xl border p-3.5 transition {{ $payment_method === $pm->method->value ? 'border-[#2E6F40] bg-[#EFF7F1]' : 'border-[#D3B68D]' }}">
                            <input type="radio" wire:model.live="payment_method" value="{{ $pm->method->value }}" class="mt-1">
                            <div class="text-sm">
                                <p class="font-bold text-[#3A2518]">{{ $pm->method->label() }}</p>
                                <p class="text-xs text-[#6F4E37]">
                                    @if($pm->method->value === 'cash')
                                        Bayar langsung ke penjual/kurir desa saat serah terima barang.
                                    @elseif($pm->method->value === 'qris_static')
                                        Scan QRIS toko lalu unggah bukti bayar untuk dikonfirmasi penjual.
                                    @else
                                        QRIS otomatis per pesanan, status langsung lunas setelah dibayar.
                                    @endif
                                </p>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#533825] mb-1">Catatan untuk Penjual (Opsional)</label>
                    <input type="text" wire:model="buyer_notes" placeholder="Contoh: tingkat kepedasan sedang, bungkus terpisah..."
                        class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm">
                </div>
            </section>
        </div>

        {{-- Ringkasan Pesanan --}}
        <aside class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4 sticky top-24">
                <h2 class="font-extrabold text-base text-[#3A2518]">Ringkasan Pesanan</h2>
                <div class="divide-y divide-[#E5D3B8]/60 text-sm">
                    @foreach($items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <span>{{ $item->product->name }} <strong class="text-[#6F4E37]">x{{ $item->quantity }}</strong></span>
                            <span class="font-bold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#E5D3B8] pt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-[#6F4E37]">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6F4E37]">Ongkos Kirim</span>
                        <span class="font-semibold">{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost, 0, ',', '.') : 'Gratis (Rp 0)' }}</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-[#2E6F40] pt-2 border-t border-[#E5D3B8]">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-3.5 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-extrabold text-sm transition shadow-sm">
                    <span wire:loading.remove>Buat Pesanan Sekarang</span>
                    <span wire:loading>Memproses Pesanan...</span>
                </button>
            </div>
        </aside>
    </form>
</div>
