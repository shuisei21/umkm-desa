<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-[rgba(27,26,23,.12)] pb-5">
        <div>
            <a href="{{ route('orders.index') }}" class="he-underline-link text-xs font-semibold text-[#2F5D3A]">&larr; Semua Pesanan</a>
            <h1 class="font-display text-3xl font-medium text-[#1B1A17] mt-2 he-tabular">Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-[#1B1A17]/65 mt-1">Toko: <strong class="text-[#1B1A17]">{{ $order->shop?->name }}</strong> &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>
        <span class="self-start px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#2F5D3A]/12 text-[#2F5D3A] border border-[#2F5D3A]/20">
            {{ $order->status->label() }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            {{-- Kode Pengambilan (khusus Ambil di Tempat) --}}
            @if($order->delivery_type->value === 'pickup' && $order->pickup_code)
                <section class="rounded-[14px] bg-[#0E1F16] he-grain text-[#F5EEDF] p-6 space-y-2 border border-[#D9A441]/35">
                    <p class="he-eyebrow text-[#D9A441]">Kode Pengambilan di Tempat</p>
                    <p class="font-display text-4xl font-medium tracking-widest text-[#F5EEDF] he-tabular">{{ $order->pickup_code }}</p>
                    <p class="text-xs text-[#F5EEDF]/80 leading-relaxed">
                        Tunjukkan kode ini kepada penjual saat mengambil pesanan di: <strong class="text-[#F5EEDF]">{{ $order->shop?->pickup_address ?: $order->shop?->address }}</strong>.
                        @if($order->pickup_date)
                            Jadwal: <strong class="text-[#F5EEDF]">{{ $order->pickup_date->translatedFormat('d M Y') }}</strong>
                            @if($order->pickupSlot) ({{ $order->pickupSlot->display_label }}) @endif
                        @endif
                    </p>
                    @if($order->pickup_verified_at)
                        <p class="text-xs font-semibold text-[#D9A441]">Sudah diverifikasi pada {{ $order->pickup_verified_at->translatedFormat('d M Y, H:i') }}.</p>
                    @endif
                </section>
            @endif

            {{-- Timeline Produksi (untuk produk dibuat sesuai pesanan) --}}
            @if($order->has_mto_items)
                <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="font-display text-xl font-medium text-[#1B1A17]">Pelacakan Status Produksi</h2>
                        @if($order->estimated_ready_at)
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#D9A441]/20 text-[#1B1A17]">
                                Estimasi Selesai: {{ $order->estimated_ready_at->translatedFormat('d M Y') }}
                            </span>
                        @endif
                    </div>

                    <ol class="relative border-l-2 border-[rgba(27,26,23,.14)] ml-3 space-y-5">
                        @foreach($stages as $stage)
                            @php
                                $log = $order->productionLogs->firstWhere('production_stage_id', $stage->id);
                            @endphp
                            <li class="pl-5 relative">
                                <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 {{ $log ? 'bg-[#2F5D3A] border-[#2F5D3A]' : 'bg-[#FBF7EE] border-[rgba(27,26,23,.25)]' }}"></span>
                                <p class="font-semibold text-sm {{ $log ? 'text-[#2F5D3A]' : 'text-[#1B1A17]/60' }}">{{ $stage->name }}</p>
                                @if($log)
                                    <p class="text-[11px] text-[#1B1A17]/55 he-tabular">{{ $log->recorded_at->translatedFormat('d M Y, H:i') }}</p>
                                    @if($log->notes)
                                        <p class="text-xs text-[#1B1A17] mt-1">{{ $log->notes }}</p>
                                    @endif
                                    @if($log->photo_url)
                                        <img src="{{ $log->photo_url }}" alt="Progres {{ $stage->name }}" loading="lazy"
                                             class="mt-2 w-40 rounded-[10px] border border-[rgba(27,26,23,.12)]">
                                    @endif
                                @else
                                    <p class="text-[11px] text-[#1B1A17]/45">Menunggu tahap ini</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            {{-- Rincian Pengiriman & Item --}}
            <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-[#1B1A17]">Detail Pengantaran &amp; Produk</h2>
                <div class="text-sm text-[#1B1A17]/80 space-y-1">
                    <p>Metode: <strong class="text-[#1B1A17]">{{ $order->delivery_type->label() }}</strong></p>
                    @if($order->courier_name)
                        <p>Kurir: <strong class="text-[#1B1A17]">{{ $order->courier_name }}</strong></p>
                    @endif
                    @if($order->tracking_number)
                        <p>No. Resi: <strong class="text-[#2F5D3A] he-tabular">{{ $order->tracking_number }}</strong></p>
                    @endif
                    @if($order->shipping_address && $order->delivery_type->value !== 'pickup')
                        <p>Alamat: {{ $order->shipping_address }}</p>
                    @endif
                </div>

                <div class="divide-y divide-[rgba(27,26,23,.10)] border-t border-[rgba(27,26,23,.12)] pt-3 text-sm">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <div>
                                <p class="font-semibold text-[#1B1A17]">{{ $item->product_name }}</p>
                                <p class="text-xs text-[#1B1A17]/65 he-tabular">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold he-tabular whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                @if(in_array($order->status->value, ['dikirim', 'dalam_pengantaran'], true))
                    <button type="button" wire:click="confirmReceived" class="he-btn he-btn-forest w-full">
                        Konfirmasi Pesanan Sudah Diterima
                    </button>
                @endif
            </section>

            {{-- Form Ulasan setelah Pesanan Selesai --}}
            @if($order->status->value === 'selesai')
                <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4">
                    <h2 class="font-display text-xl font-medium text-[#1B1A17]">Beri Ulasan &amp; Rating</h2>
                    @foreach($order->items as $item)
                        @php $existing = $order->reviews->firstWhere('product_id', $item->product_id); @endphp
                        <div class="p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)] space-y-2.5">
                            <p class="font-semibold text-sm text-[#1B1A17]">{{ $item->product_name }}</p>
                            @if($existing)
                                <p class="text-xs font-semibold text-[#B5532F] he-tabular">{{ str_repeat('★', $existing->rating) }} ({{ $existing->rating }}/5)</p>
                                <p class="text-sm text-[#1B1A17]/80">{{ $existing->comment }}</p>
                            @else
                                <div class="flex items-center gap-2 text-sm">
                                    <label class="text-xs font-semibold">Rating:</label>
                                    <select wire:model="reviewRatings.{{ $item->product_id }}" class="min-h-[36px] rounded-[8px] border border-[rgba(27,26,23,.16)] px-2 py-1 text-xs bg-[#FBF7EE]">
                                        <option value="5">★★★★★ (5 - Sangat Baik)</option>
                                        <option value="4">★★★★ (4 - Baik)</option>
                                        <option value="3">★★★ (3 - Cukup)</option>
                                        <option value="2">★★ (2 - Kurang)</option>
                                        <option value="1">★ (1 - Buruk)</option>
                                    </select>
                                </div>
                                <textarea wire:model="reviewComments.{{ $item->product_id }}" rows="2" placeholder="Ceritakan pengalaman Anda dengan produk UMKM ini..."
                                    class="w-full rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2 text-sm bg-[#FBF7EE]"></textarea>
                                <button type="button" wire:click="submitReview({{ $item->product_id }})" class="he-btn he-btn-forest">
                                    Kirim Ulasan
                                </button>
                            @endif
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        {{-- Kolom Pembayaran --}}
        <aside class="lg:col-span-5 space-y-5">
            @if($order->payment)
                <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 space-y-4" style="box-shadow: var(--he-shadow-soft);">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-xl font-medium text-[#1B1A17]">Pembayaran</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#D9A441]/20 text-[#1B1A17]">
                            {{ $order->payment->status->label() }}
                        </span>
                    </div>

                    <div class="text-sm space-y-1.5">
                        <p>Metode: <strong>{{ $order->payment->method->label() }}</strong></p>
                        <p class="he-tabular">Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                        <p class="he-tabular">Ongkir: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                        <p class="font-display text-2xl font-medium text-[#0E1F16] pt-2 border-t border-[rgba(27,26,23,.10)] he-tabular">
                            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                        @if($order->payment->expires_at && $order->payment->status->value === 'menunggu')
                            <p class="text-xs text-[#B5532F] font-semibold">
                                Batas bayar: {{ $order->payment->expires_at->translatedFormat('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>

                    {{-- QRIS Dinamis --}}
                    @if($order->payment->method->value === 'qris_dynamic' && $order->payment->status->value === 'menunggu')
                        <div class="p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)] text-center space-y-2">
                            <p class="text-xs font-semibold text-[#1B1A17]">Scan QRIS Dinamis untuk Membayar</p>
                            @if($order->payment->qris_url)
                                <img src="{{ $order->payment->qris_url }}" alt="QRIS Dinamis" class="mx-auto w-56 h-56 rounded-[10px] bg-white p-2 border border-[rgba(27,26,23,.12)]">
                            @endif
                            <p class="text-[11px] text-[#1B1A17]/65">Status otomatis berubah menjadi Lunas setelah pembayaran diterima.</p>
                        </div>
                    @endif

                    {{-- QRIS Statis --}}
                    @if($order->payment->method->value === 'qris_static' && in_array($order->payment->status->value, ['menunggu', 'menunggu_konfirmasi'], true))
                        <div class="p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)] space-y-3">
                            <p class="text-xs font-semibold text-[#1B1A17]">QRIS Toko {{ $order->shop?->name }}</p>
                            @if($staticQris?->qris_image_url)
                                <img src="{{ $staticQris->qris_image_url }}" alt="QRIS Toko" class="mx-auto w-56 rounded-[10px] border border-[rgba(27,26,23,.12)] bg-white p-2">
                            @else
                                <p class="text-xs text-[#1B1A17]/65">Hubungi penjual via WhatsApp jika gambar QRIS belum tampil.</p>
                            @endif

                            @if($order->payment->proof_image_url)
                                <div class="text-center space-y-1">
                                    <p class="text-xs font-semibold text-[#2F5D3A]">Bukti Bayar Terunggah:</p>
                                    <img src="{{ $order->payment->proof_image_url }}" alt="Bukti Bayar" class="mx-auto w-40 rounded-[10px] border border-[rgba(27,26,23,.12)]">
                                </div>
                            @endif

                            @if($order->payment->status->value === 'menunggu')
                                <form wire:submit.prevent="uploadPaymentProof" class="space-y-2.5">
                                    <label class="block text-xs font-semibold text-[#1B1A17]/75">Unggah Bukti Transfer QRIS</label>
                                    <input type="file" wire:model="proofFile" accept="image/*" class="text-xs w-full">
                                    @error('proofFile') <p class="text-xs text-[#B5532F]">{{ $message }}</p> @enderror
                                    <button type="submit" class="he-btn he-btn-forest w-full">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    {{-- Tunai --}}
                    @if($order->payment->method->value === 'cash')
                        <div class="p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)] text-xs text-[#1B1A17]/80 leading-relaxed">
                            @if($order->payment->status->value === 'lunas')
                                Pembayaran tunai sebesar <strong class="he-tabular">Rp {{ number_format((int) $order->payment->paid_amount, 0, ',', '.') }}</strong>
                                telah diterima pada {{ $order->payment->paid_at?->translatedFormat('d M Y, H:i') }}.
                            @else
                                Siapkan uang tunai pas sebesar <strong class="he-tabular">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat serah terima barang.
                            @endif
                        </div>
                    @endif
                </section>
            @endif
        </aside>
    </div>
</div>
