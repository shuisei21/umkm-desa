<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-8">
    <div class="border-b border-[var(--garis)] pb-5">
        <a href="{{ route('cart') }}" class="he-underline-link text-sm font-medium text-hijau">Kembali ke keranjang</a>
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks mt-2">Checkout — {{ $shop->name }}</h1>
    </div>

    @if ($errors->any())
        <div class="rounded-[12px] he-badge-gagal px-4 py-3 text-sm space-y-1 block w-full" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form wire:submit.prevent="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-5">
            {{-- Data Penerima --}}
            <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-teks">1. Data penerima</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-sm font-medium text-teks mb-1.5">Nama penerima</label>
                        <input type="text" wire:model="recipient_name" required class="he-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-teks mb-1.5">No. WhatsApp atau HP</label>
                        <input type="text" wire:model="recipient_phone" required class="he-input">
                    </div>
                </div>
            </section>

            {{-- Metode Penerimaan --}}
            <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-teks">2. Metode pengantaran atau pengambilan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    @foreach($shop->deliveryMethods as $dm)
                        <label class="cursor-pointer min-h-[44px] flex items-center justify-center text-center rounded-[10px] border p-3 text-sm font-semibold transition-colors {{ $delivery_type === $dm->type->value ? 'border-hijau bg-hijau text-teks-terang' : 'border-[var(--garis-kuat)] bg-krem text-teks' }}">
                            <input type="radio" wire:model.live="delivery_type" value="{{ $dm->type->value }}" class="sr-only">
                            <span>{{ $dm->type->label() }}</span>
                        </label>
                    @endforeach
                </div>

                @if($delivery_type === 'pickup')
                    <div class="p-4 rounded-[12px] bg-krem border border-[var(--garis)] space-y-3 text-sm">
                        <p class="font-semibold text-teks">Lokasi pengambilan: {{ $shop->pickup_address ?: $shop->address }}</p>
                        @if($shop->opening_hours)
                            <p class="text-xs text-redup">Jam buka: {{ $shop->opening_hours }}</p>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-teks mb-1">Tanggal pengambilan</label>
                                <input type="date" wire:model="pickup_date" min="{{ now()->toDateString() }}" class="he-input bg-permukaan">
                            </div>
                            @if($shop->pickupSlots->isNotEmpty())
                                <div>
                                    <label class="block text-xs font-medium text-teks mb-1">Jadwal atau jam</label>
                                    <select wire:model="pickup_slot_id" class="he-input bg-permukaan">
                                        @foreach($shop->pickupSlots as $slot)
                                            <option value="{{ $slot->id }}">{{ $slot->display_label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        <p class="text-xs text-hijau font-medium">Tanpa ongkir. Anda akan mendapat kode pengambilan setelah pesanan dibuat.</p>
                    </div>
                @elseif($delivery_type === 'village_courier')
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-teks mb-1">Pilih zona antar desa</label>
                            <select wire:model.live="delivery_zone_id" class="he-input bg-permukaan">
                                @foreach($shop->deliveryZones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->zone_name }} — Rp {{ number_format($zone->fee, 0, ',', '.') }} {{ $zone->estimated_time ? "({$zone->estimated_time})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-teks mb-1">Alamat lengkap pengantaran</label>
                            <textarea wire:model="shipping_address" rows="2" class="he-input" placeholder="RT/RW, patokan rumah..."></textarea>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-teks mb-1">Pilih kurir ekspedisi</label>
                            <select wire:model="courier_name" class="he-input bg-permukaan">
                                <option value="JNE Reguler">JNE Reguler</option>
                                <option value="J&T Express">J&amp;T Express</option>
                                <option value="Pos Indonesia">Pos Indonesia</option>
                                <option value="SiCepat Reguler">SiCepat Reguler</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-teks mb-1">Alamat tujuan ekspedisi</label>
                            <textarea wire:model="shipping_address" rows="2" class="he-input" placeholder="Jalan, desa/kelurahan, kecamatan, kabupaten, kode pos"></textarea>
                        </div>
                    </div>
                @endif
            </section>

            {{-- Metode Pembayaran --}}
            <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-teks">3. Metode pembayaran</h2>
                <div class="space-y-2.5">
                    @foreach($availablePaymentMethods as $pm)
                        <label class="flex items-start gap-3 cursor-pointer rounded-[12px] border p-4 transition-colors {{ $payment_method === $pm->method->value ? 'border-hijau bg-krem' : 'border-[var(--garis)] bg-permukaan' }}">
                            <input type="radio" wire:model.live="payment_method" value="{{ $pm->method->value }}" class="mt-1 accent-[var(--hijau)]">
                            <div class="text-sm">
                                <p class="font-semibold text-teks">{{ $pm->method->label() }}</p>
                                <p class="text-xs text-redup mt-0.5">
                                    @if($pm->method->value === 'cash')
                                        Bayar langsung ke penjual atau kurir desa saat serah terima barang.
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
                    <label class="block text-sm font-medium text-teks mb-1">Catatan untuk penjual (opsional)</label>
                    <input type="text" wire:model="buyer_notes" placeholder="Contoh: tingkat kepedasan sedang, bungkus terpisah" class="he-input">
                </div>
            </section>
        </div>

        {{-- Ringkasan Pesanan --}}
        <aside class="lg:col-span-5">
            <div class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4 sticky top-24" style="box-shadow: var(--bayangan-kartu);">
                <h2 class="font-display text-xl font-medium text-teks">Ringkasan pesanan</h2>
                <div class="divide-y divide-[var(--garis)] text-sm">
                    @foreach($items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <span class="text-teks">{{ $item->product->name }} <strong class="text-redup he-tabular">x{{ $item->quantity }}</strong></span>
                            <span class="font-semibold text-teks he-tabular whitespace-nowrap">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[var(--garis)] pt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-redup">Subtotal</span>
                        <span class="font-semibold text-teks he-tabular">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-redup">Ongkos kirim</span>
                        <span class="font-semibold text-teks he-tabular">{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost, 0, ',', '.') : 'Gratis (Rp 0)' }}</span>
                    </div>
                    <div class="flex justify-between items-baseline text-base font-semibold text-teks pt-3 border-t border-[var(--garis)]">
                        <span>Total bayar</span>
                        <span class="font-display text-2xl font-medium text-teks he-tabular">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="he-btn he-btn-primary w-full">
                    <span wire:loading.remove>Buat pesanan sekarang</span>
                    <span wire:loading>Memproses pesanan...</span>
                </button>
            </div>
        </aside>
    </form>
</div>
