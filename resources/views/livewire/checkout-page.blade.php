<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-8">
    <div class="border-b border-[rgba(27,26,23,.12)] pb-5">
        <a href="{{ route('cart') }}" class="he-underline-link text-xs font-semibold text-[#2F5D3A]">&larr; Kembali ke Keranjang</a>
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17] mt-2">Checkout — {{ $shop->name }}</h1>
    </div>

    @if ($errors->any())
        <div class="rounded-[12px] bg-[#B5532F]/10 border border-[#B5532F]/30 px-4 py-3 text-sm text-[#7A2E14] space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form wire:submit.prevent="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-5">
            {{-- Data Penerima --}}
            <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-[#1B1A17]">1. Data Penerima</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1.5">Nama Penerima</label>
                        <input type="text" wire:model="recipient_name" required class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/45 px-3.5 py-2 text-sm text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1.5">No. WhatsApp / HP</label>
                        <input type="text" wire:model="recipient_phone" required class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/45 px-3.5 py-2 text-sm text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
                    </div>
                </div>
            </section>

            {{-- Metode Penerimaan --}}
            <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-[#1B1A17]">2. Metode Pengantaran / Pengambilan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    @foreach($shop->deliveryMethods as $dm)
                        <label class="cursor-pointer min-h-[44px] flex items-center justify-center text-center rounded-[10px] border p-3 text-sm font-semibold transition {{ $delivery_type === $dm->type->value ? 'border-[#2F5D3A] bg-[#2F5D3A]/10 text-[#0E1F16]' : 'border-[rgba(27,26,23,.16)] text-[#1B1A17]/75 hover:border-[#2F5D3A]/50' }}">
                            <input type="radio" wire:model.live="delivery_type" value="{{ $dm->type->value }}" class="sr-only">
                            <span>{{ $dm->type->label() }}</span>
                        </label>
                    @endforeach
                </div>

                @if($delivery_type === 'pickup')
                    <div class="p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)] space-y-3 text-sm">
                        <p class="font-semibold text-[#1B1A17]">Lokasi Pengambilan: {{ $shop->pickup_address ?: $shop->address }}</p>
                        @if($shop->opening_hours)
                            <p class="text-xs text-[#1B1A17]/65">Jam Buka: {{ $shop->opening_hours }}</p>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Tanggal Pengambilan</label>
                                <input type="date" wire:model="pickup_date" min="{{ now()->toDateString() }}" class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2 text-sm bg-[#FBF7EE]">
                            </div>
                            @if($shop->pickupSlots->isNotEmpty())
                                <div>
                                    <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Jadwal / Jam</label>
                                    <select wire:model="pickup_slot_id" class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2 text-sm bg-[#FBF7EE]">
                                        @foreach($shop->pickupSlots as $slot)
                                            <option value="{{ $slot->id }}">{{ $slot->display_label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        <p class="text-xs text-[#2F5D3A] font-medium">Tanpa ongkir. Anda akan mendapat Kode Pengambilan setelah pesanan dibuat.</p>
                    </div>
                @elseif($delivery_type === 'village_courier')
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Pilih Zona Antar Desa</label>
                            <select wire:model.live="delivery_zone_id" class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2.5 text-sm bg-[#FBF7EE]">
                                @foreach($shop->deliveryZones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->zone_name }} — Rp {{ number_format($zone->fee, 0, ',', '.') }} {{ $zone->estimated_time ? "({$zone->estimated_time})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Alamat Lengkap Pengantaran</label>
                            <textarea wire:model="shipping_address" rows="2" class="w-full rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/45 px-3 py-2 text-sm" placeholder="RT/RW, patokan rumah..."></textarea>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Pilih Kurir Ekspedisi</label>
                            <select wire:model="courier_name" class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2.5 text-sm bg-[#FBF7EE]">
                                <option value="JNE Reguler">JNE Reguler</option>
                                <option value="J&T Express">J&amp;T Express</option>
                                <option value="Pos Indonesia">Pos Indonesia</option>
                                <option value="SiCepat Reguler">SiCepat Reguler</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Alamat Tujuan Ekspedisi</label>
                            <textarea wire:model="shipping_address" rows="2" class="w-full rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/45 px-3 py-2 text-sm" placeholder="Jalan, desa/kelurahan, kecamatan, kabupaten, kode pos"></textarea>
                        </div>
                    </div>
                @endif
            </section>

            {{-- Metode Pembayaran --}}
            <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-[#1B1A17]">3. Metode Pembayaran</h2>
                <div class="space-y-2.5">
                    @foreach($availablePaymentMethods as $pm)
                        <label class="flex items-start gap-3 cursor-pointer rounded-[12px] border p-4 transition {{ $payment_method === $pm->method->value ? 'border-[#2F5D3A] bg-[#2F5D3A]/8' : 'border-[rgba(27,26,23,.16)] hover:border-[#2F5D3A]/40' }}">
                            <input type="radio" wire:model.live="payment_method" value="{{ $pm->method->value }}" class="mt-1 accent-[#2F5D3A]">
                            <div class="text-sm">
                                <p class="font-semibold text-[#1B1A17]">{{ $pm->method->label() }}</p>
                                <p class="text-xs text-[#1B1A17]/65 mt-0.5">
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
                    <label class="block text-xs font-semibold text-[#1B1A17]/75 mb-1">Catatan untuk Penjual (Opsional)</label>
                    <input type="text" wire:model="buyer_notes" placeholder="Contoh: tingkat kepedasan sedang, bungkus terpisah..."
                        class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/45 px-3.5 py-2 text-sm">
                </div>
            </section>
        </div>

        {{-- Ringkasan Pesanan --}}
        <aside class="lg:col-span-5">
            <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4 sticky top-24" style="box-shadow: var(--he-shadow-soft);">
                <h2 class="font-display text-xl font-medium text-[#1B1A17]">Ringkasan Pesanan</h2>
                <div class="divide-y divide-[rgba(27,26,23,.10)] text-sm">
                    @foreach($items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <span class="text-[#1B1A17]">{{ $item->product->name }} <strong class="text-[#1B1A17]/60 he-tabular">x{{ $item->quantity }}</strong></span>
                            <span class="font-semibold he-tabular whitespace-nowrap">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[rgba(27,26,23,.12)] pt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-[#1B1A17]/65">Subtotal</span>
                        <span class="font-semibold he-tabular">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#1B1A17]/65">Ongkos Kirim</span>
                        <span class="font-semibold he-tabular">{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost, 0, ',', '.') : 'Gratis (Rp 0)' }}</span>
                    </div>
                    <div class="flex justify-between items-baseline text-base font-semibold text-[#0E1F16] pt-3 border-t border-[rgba(27,26,23,.12)]">
                        <span>Total Bayar</span>
                        <span class="font-display text-2xl font-medium he-tabular">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="he-btn he-btn-primary w-full">
                    <span wire:loading.remove>Buat Pesanan Sekarang</span>
                    <span wire:loading>Memproses Pesanan...</span>
                </button>
            </div>
        </aside>
    </form>
</div>
