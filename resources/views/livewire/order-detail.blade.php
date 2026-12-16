<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-bold text-[#2E6F40] hover:underline">&larr; Semua Pesanan</a>
            <h1 class="text-2xl font-extrabold text-[#3A2518] mt-1">Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-[#6F4E37]">Toko: <strong>{{ $order->shop?->name }}</strong> &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>
        <span class="self-start px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-[#EFF7F1] text-[#1B4326] border border-[#2E6F40]/20">
            {{ $order->status->label() }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            {{-- Kode Pengambilan (khusus Ambil di Tempat) --}}
            @if($order->delivery_type->value === 'pickup' && $order->pickup_code)
                <section class="rounded-2xl bg-[#EFF7F1] border-2 border-[#2E6F40] p-5 space-y-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#2E6F40]">Kode Pengambilan di Tempat</p>
                    <p class="text-3xl font-black tracking-widest text-[#1B4326]">{{ $order->pickup_code }}</p>
                    <p class="text-xs text-[#3A2518]">
                        Tunjukkan kode ini kepada penjual saat mengambil pesanan di: <strong>{{ $order->shop?->pickup_address ?: $order->shop?->address }}</strong>.
                        @if($order->pickup_date)
                            Jadwal: <strong>{{ $order->pickup_date->translatedFormat('d M Y') }}</strong>
                            @if($order->pickupSlot) ({{ $order->pickupSlot->display_label }}) @endif
                        @endif
                    </p>
                    @if($order->pickup_verified_at)
                        <p class="text-xs font-bold text-emerald-800">Sudah diverifikasi pada {{ $order->pickup_verified_at->translatedFormat('d M Y, H:i') }}.</p>
                    @endif
                </section>
            @endif

            {{-- Timeline Produksi (untuk produk dibuat sesuai pesanan) --}}
            @if($order->has_mto_items)
                <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="font-extrabold text-base text-[#3A2518]">Pelacakan Status Produksi</h2>
                        @if($order->estimated_ready_at)
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-900">
                                Estimasi Selesai: {{ $order->estimated_ready_at->translatedFormat('d M Y') }}
                            </span>
                        @endif
                    </div>

                    <ol class="relative border-l-2 border-[#E5D3B8] ml-3 space-y-5">
                        @foreach($stages as $stage)
                            @php
                                $log = $order->productionLogs->firstWhere('production_stage_id', $stage->id);
                            @endphp
                            <li class="pl-5 relative">
                                <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 {{ $log ? 'bg-[#2E6F40] border-[#2E6F40]' : 'bg-white border-[#D3B68D]' }}"></span>
                                <p class="font-bold text-sm {{ $log ? 'text-[#2E6F40]' : 'text-[#6F4E37]' }}">{{ $stage->name }}</p>
                                @if($log)
                                    <p class="text-[11px] text-[#6F4E37]">{{ $log->recorded_at->translatedFormat('d M Y, H:i') }}</p>
                                    @if($log->notes)
                                        <p class="text-xs text-[#3A2518] mt-1">{{ $log->notes }}</p>
                                    @endif
                                    @if($log->photo_url)
                                        <img src="{{ $log->photo_url }}" alt="Progres {{ $stage->name }}" loading="lazy"
                                             class="mt-2 w-40 rounded-xl border border-[#E5D3B8]">
                                    @endif
                                @else
                                    <p class="text-[11px] text-[#6F4E37]/70">Menunggu tahap ini</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            {{-- Rincian Pengiriman & Item --}}
            <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                <h2 class="font-extrabold text-base text-[#3A2518]">Detail Pengantaran &amp; Produk</h2>
                <div class="text-sm text-[#533825] space-y-1">
                    <p>Metode: <strong>{{ $order->delivery_type->label() }}</strong></p>
                    @if($order->courier_name)
                        <p>Kurir: <strong>{{ $order->courier_name }}</strong></p>
                    @endif
                    @if($order->tracking_number)
                        <p>No. Resi: <strong class="text-[#2E6F40]">{{ $order->tracking_number }}</strong></p>
                    @endif
                    @if($order->shipping_address && $order->delivery_type->value !== 'pickup')
                        <p>Alamat: {{ $order->shipping_address }}</p>
                    @endif
                </div>

                <div class="divide-y divide-[#E5D3B8]/60 border-t border-[#E5D3B8] pt-3 text-sm">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <div>
                                <p class="font-bold text-[#3A2518]">{{ $item->product_name }}</p>
                                <p class="text-xs text-[#6F4E37]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                @if(in_array($order->status->value, ['dikirim', 'dalam_pengantaran'], true))
                    <button type="button" wire:click="confirmReceived"
                        class="w-full py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-extrabold text-sm">
                        Konfirmasi Pesanan Sudah Diterima
                    </button>
                @endif
            </section>

            {{-- Form Ulasan setelah Pesanan Selesai --}}
            @if($order->status->value === 'selesai')
                <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                    <h2 class="font-extrabold text-base text-[#3A2518]">Beri Ulasan &amp; Rating</h2>
                    @foreach($order->items as $item)
                        @php $existing = $order->reviews->firstWhere('product_id', $item->product_id); @endphp
                        <div class="p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] space-y-2.5">
                            <p class="font-bold text-sm text-[#3A2518]">{{ $item->product_name }}</p>
                            @if($existing)
                                <p class="text-xs font-bold text-amber-700">{{ str_repeat('★', $existing->rating) }} ({{ $existing->rating }}/5)</p>
                                <p class="text-sm text-[#533825]">{{ $existing->comment }}</p>
                            @else
                                <div class="flex items-center gap-2 text-sm">
                                    <label class="text-xs font-bold">Rating:</label>
                                    <select wire:model="reviewRatings.{{ $item->product_id }}" class="rounded-lg border border-[#D3B68D] px-2 py-1 text-xs bg-white">
                                        <option value="5">★★★★★ (5 - Sangat Baik)</option>
                                        <option value="4">★★★★ (4 - Baik)</option>
                                        <option value="3">★★★ (3 - Cukup)</option>
                                        <option value="2">★★ (2 - Kurang)</option>
                                        <option value="1">★ (1 - Buruk)</option>
                                    </select>
                                </div>
                                <textarea wire:model="reviewComments.{{ $item->product_id }}" rows="2" placeholder="Ceritakan pengalaman Anda dengan produk UMKM ini..."
                                    class="w-full rounded-xl border border-[#D3B68D] px-3 py-2 text-sm bg-white"></textarea>
                                <button type="button" wire:click="submitReview({{ $item->product_id }})"
                                    class="px-4 py-2 rounded-xl bg-[#2E6F40] text-white text-xs font-bold">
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
                <section class="bg-white rounded-2xl border border-[#E5D3B8] p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold text-base text-[#3A2518]">Pembayaran</h2>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                            {{ $order->payment->status->label() }}
                        </span>
                    </div>

                    <div class="text-sm space-y-1">
                        <p>Metode: <strong>{{ $order->payment->method->label() }}</strong></p>
                        <p>Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                        <p>Ongkir: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                        <p class="text-lg font-extrabold text-[#2E6F40] pt-1">
                            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                        @if($order->payment->expires_at && $order->payment->status->value === 'menunggu')
                            <p class="text-xs text-red-700 font-semibold">
                                Batas bayar: {{ $order->payment->expires_at->translatedFormat('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>

                    {{-- QRIS Dinamis --}}
                    @if($order->payment->method->value === 'qris_dynamic' && $order->payment->status->value === 'menunggu')
                        <div class="p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] text-center space-y-2">
                            <p class="text-xs font-bold text-[#3A2518]">Scan QRIS Dinamis untuk Membayar</p>
                            @if($order->payment->qris_url)
                                <img src="{{ $order->payment->qris_url }}" alt="QRIS Dinamis" class="mx-auto w-56 h-56 rounded-xl bg-white p-2 border">
                            @endif
                            <p class="text-[11px] text-[#6F4E37]">Status otomatis berubah menjadi Lunas setelah pembayaran diterima.</p>
                        </div>
                    @endif

                    {{-- QRIS Statis --}}
                    @if($order->payment->method->value === 'qris_static' && in_array($order->payment->status->value, ['menunggu', 'menunggu_konfirmasi'], true))
                        <div class="p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] space-y-3">
                            <p class="text-xs font-bold text-[#3A2518]">QRIS Toko {{ $order->shop?->name }}</p>
                            @if($staticQris?->qris_image_url)
                                <img src="{{ $staticQris->qris_image_url }}" alt="QRIS Toko" class="mx-auto w-56 rounded-xl border bg-white p-2">
                            @else
                                <p class="text-xs text-[#6F4E37]">Hubungi penjual via WhatsApp jika gambar QRIS belum tampil.</p>
                            @endif

                            @if($order->payment->proof_image_url)
                                <div class="text-center space-y-1">
                                    <p class="text-xs font-bold text-emerald-800">Bukti Bayar Terunggah:</p>
                                    <img src="{{ $order->payment->proof_image_url }}" alt="Bukti Bayar" class="mx-auto w-40 rounded-lg border">
                                </div>
                            @endif

                            @if($order->payment->status->value === 'menunggu')
                                <form wire:submit.prevent="uploadPaymentProof" class="space-y-2">
                                    <label class="block text-xs font-bold text-[#533825]">Unggah Bukti Transfer QRIS</label>
                                    <input type="file" wire:model="proofFile" accept="image/*" class="text-xs w-full">
                                    @error('proofFile') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2E6F40] text-white font-bold text-xs">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    {{-- Tunai --}}
                    @if($order->payment->method->value === 'cash')
                        <div class="p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] text-xs text-[#533825]">
                            @if($order->payment->status->value === 'lunas')
                                Pembayaran tunai sebesar <strong>Rp {{ number_format((int) $order->payment->paid_amount, 0, ',', '.') }}</strong>
                                telah diterima pada {{ $order->payment->paid_at?->translatedFormat('d M Y, H:i') }}.
                            @else
                                Siapkan uang tunai pas sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat serah terima barang.
                            @endif
                        </div>
                    @endif
                </section>
            @endif
        </aside>
    </div>
</div>
