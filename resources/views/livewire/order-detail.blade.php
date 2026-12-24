<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-[var(--garis)] pb-5">
        <div>
            <a href="{{ route('orders.index') }}" class="he-underline-link text-sm font-medium text-hijau">Semua pesanan</a>
            <h1 class="font-display text-3xl font-medium text-teks mt-2 he-tabular">Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs sm:text-sm text-redup mt-1">Toko: <strong class="text-teks">{{ $order->shop?->name }}</strong> — {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>
        <x-ui.badge tone="sukses" class="self-start">{{ $order->status->label() }}</x-ui.badge>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            {{-- Kode Pengambilan --}}
            @if($order->delivery_type->value === 'pickup' && $order->pickup_code)
                <section class="rounded-[14px] bg-permukaan text-teks p-6 space-y-2 border-2 border-hijau">
                    <p class="text-xs font-semibold text-terakota">Kode pengambilan di tempat</p>
                    <p class="font-display text-4xl font-medium tracking-widest text-hijau he-tabular">{{ $order->pickup_code }}</p>
                    <p class="text-sm text-redup leading-relaxed">
                        Tunjukkan kode ini kepada penjual saat mengambil pesanan di: <strong class="text-teks">{{ $order->shop?->pickup_address ?: $order->shop?->address }}</strong>.
                        @if($order->pickup_date)
                            Jadwal: <strong class="text-teks">{{ $order->pickup_date->translatedFormat('d M Y') }}</strong>
                            @if($order->pickupSlot) ({{ $order->pickupSlot->display_label }}) @endif
                        @endif
                    </p>
                    @if($order->pickup_verified_at)
                        <p class="text-xs font-semibold text-hijau">Sudah diverifikasi pada {{ $order->pickup_verified_at->translatedFormat('d M Y, H:i') }}.</p>
                    @endif
                </section>
            @endif

            {{-- Timeline Produksi --}}
            @if($order->has_mto_items)
                <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="font-display text-xl font-medium text-teks">Pelacakan status produksi</h2>
                        @if($order->estimated_ready_at)
                            <x-ui.badge tone="tunggu">Estimasi selesai: {{ $order->estimated_ready_at->translatedFormat('d M Y') }}</x-ui.badge>
                        @endif
                    </div>

                    <ol class="relative border-l-2 border-[var(--garis-kuat)] ml-3 space-y-5">
                        @foreach($stages as $stage)
                            @php $log = $order->productionLogs->firstWhere('production_stage_id', $stage->id); @endphp
                            <li class="pl-5 relative">
                                <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 {{ $log ? 'bg-hijau border-hijau' : 'bg-permukaan border-[var(--garis-kuat)]' }}"></span>
                                <p class="font-semibold text-sm {{ $log ? 'text-hijau' : 'text-redup' }}">{{ $stage->name }}</p>
                                @if($log)
                                    <p class="text-xs text-redup he-tabular">{{ $log->recorded_at->translatedFormat('d M Y, H:i') }}</p>
                                    @if($log->notes)
                                        <p class="text-sm text-teks mt-1">{{ $log->notes }}</p>
                                    @endif
                                    @if($log->photo_url)
                                        <img src="{{ $log->photo_url }}" alt="Progres {{ $stage->name }}" loading="lazy"
                                             class="mt-2 w-40 rounded-[10px] border border-[var(--garis)]">
                                    @endif
                                @else
                                    <p class="text-xs text-redup">Menunggu tahap ini</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            {{-- Rincian Pengiriman & Item --}}
            <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4">
                <h2 class="font-display text-xl font-medium text-teks">Detail pengantaran dan produk</h2>
                <div class="text-sm text-redup space-y-1">
                    <p>Metode: <strong class="text-teks">{{ $order->delivery_type->label() }}</strong></p>
                    @if($order->courier_name)
                        <p>Kurir: <strong class="text-teks">{{ $order->courier_name }}</strong></p>
                    @endif
                    @if($order->tracking_number)
                        <p>No. resi: <strong class="text-hijau he-tabular">{{ $order->tracking_number }}</strong></p>
                    @endif
                    @if($order->shipping_address && $order->delivery_type->value !== 'pickup')
                        <p>Alamat: <span class="text-teks">{{ $order->shipping_address }}</span></p>
                    @endif
                </div>

                <div class="divide-y divide-[var(--garis)] border-t border-[var(--garis)] pt-3 text-sm">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex justify-between gap-2">
                            <div>
                                <p class="font-semibold text-teks">{{ $item->product_name }}</p>
                                <p class="text-xs text-redup he-tabular">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold text-teks he-tabular whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                @if(in_array($order->status->value, ['dikirim', 'dalam_pengantaran'], true))
                    <button type="button" wire:click="confirmReceived" class="he-btn he-btn-primary w-full">
                        Konfirmasi pesanan sudah diterima
                    </button>
                @endif
            </section>

            {{-- Form Ulasan --}}
            @if($order->status->value === 'selesai')
                <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4">
                    <h2 class="font-display text-xl font-medium text-teks">Beri ulasan dan rating</h2>
                    @foreach($order->items as $item)
                        @php $existing = $order->reviews->firstWhere('product_id', $item->product_id); @endphp
                        <div class="p-4 rounded-[12px] bg-krem border border-[var(--garis)] space-y-2.5">
                            <p class="font-semibold text-sm text-teks">{{ $item->product_name }}</p>
                            @if($existing)
                                <p class="text-xs font-semibold text-terakota he-tabular">{{ str_repeat('★', $existing->rating) }} ({{ $existing->rating }}/5)</p>
                                <p class="text-sm text-teks">{{ $existing->comment }}</p>
                            @else
                                <div class="flex items-center gap-2 text-sm">
                                    <label class="text-xs font-semibold text-teks">Rating:</label>
                                    <select wire:model="reviewRatings.{{ $item->product_id }}" class="he-input bg-permukaan !w-auto !min-h-[38px] !py-1 text-xs">
                                        <option value="5">★★★★★ (5 - Sangat baik)</option>
                                        <option value="4">★★★★ (4 - Baik)</option>
                                        <option value="3">★★★ (3 - Cukup)</option>
                                        <option value="2">★★ (2 - Kurang)</option>
                                        <option value="1">★ (1 - Buruk)</option>
                                    </select>
                                </div>
                                <textarea wire:model="reviewComments.{{ $item->product_id }}" rows="2" placeholder="Ceritakan pengalaman Anda dengan produk UMKM ini" class="he-input bg-permukaan"></textarea>
                                <button type="button" wire:click="submitReview({{ $item->product_id }})" class="he-btn he-btn-primary">
                                    Kirim ulasan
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
                <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 space-y-4" style="box-shadow: var(--bayangan-kartu);">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-xl font-medium text-teks">Pembayaran</h2>
                        <x-ui.badge tone="tunggu">{{ $order->payment->status->label() }}</x-ui.badge>
                    </div>

                    <div class="text-sm space-y-1.5 text-redup">
                        <p>Metode: <strong class="text-teks">{{ $order->payment->method->label() }}</strong></p>
                        <p class="he-tabular">Subtotal: <span class="text-teks">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></p>
                        <p class="he-tabular">Ongkir: <span class="text-teks">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></p>
                        <p class="font-display text-2xl font-medium text-teks pt-2 border-t border-[var(--garis)] he-tabular">
                            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                        @if($order->payment->expires_at && $order->payment->status->value === 'menunggu')
                            <p class="text-xs text-terakota font-semibold">
                                Batas bayar: {{ $order->payment->expires_at->translatedFormat('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>

                    @if($order->payment->method->value === 'qris_dynamic' && $order->payment->status->value === 'menunggu')
                        <div class="p-4 rounded-[12px] bg-krem border border-[var(--garis)] text-center space-y-2">
                            <p class="text-xs font-semibold text-teks">Scan QRIS dinamis untuk membayar</p>
                            @if($order->payment->qris_url)
                                <img src="{{ $order->payment->qris_url }}" alt="QRIS Dinamis" class="mx-auto w-56 h-56 rounded-[10px] bg-white p-2 border border-[var(--garis)]">
                            @endif
                            <p class="text-xs text-redup">Status otomatis berubah menjadi Lunas setelah pembayaran diterima.</p>
                        </div>
                    @endif

                    @if($order->payment->method->value === 'qris_static' && in_array($order->payment->status->value, ['menunggu', 'menunggu_konfirmasi'], true))
                        <div class="p-4 rounded-[12px] bg-krem border border-[var(--garis)] space-y-3">
                            <p class="text-xs font-semibold text-teks">QRIS toko {{ $order->shop?->name }}</p>
                            @if($staticQris?->qris_image_url)
                                <img src="{{ $staticQris->qris_image_url }}" alt="QRIS Toko" class="mx-auto w-56 rounded-[10px] border border-[var(--garis)] bg-white p-2">
                            @else
                                <p class="text-xs text-redup">Hubungi penjual via WhatsApp jika gambar QRIS belum tampil.</p>
                            @endif

                            @if($order->payment->proof_image_url)
                                <div class="text-center space-y-1">
                                    <p class="text-xs font-semibold text-hijau">Bukti bayar terunggah:</p>
                                    <img src="{{ $order->payment->proof_image_url }}" alt="Bukti Bayar" class="mx-auto w-40 rounded-[10px] border border-[var(--garis)]">
                                </div>
                            @endif

                            @if($order->payment->status->value === 'menunggu')
                                <form wire:submit.prevent="uploadPaymentProof" class="space-y-2.5">
                                    <label class="block text-xs font-semibold text-teks">Unggah bukti transfer QRIS</label>
                                    <input type="file" wire:model="proofFile" accept="image/*" class="text-xs w-full text-teks">
                                    @error('proofFile') <p class="text-xs text-terakota">{{ $message }}</p> @enderror
                                    <button type="submit" class="he-btn he-btn-primary w-full">
                                        Kirim bukti pembayaran
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    @if($order->payment->method->value === 'cash')
                        <div class="p-4 rounded-[12px] bg-krem border border-[var(--garis)] text-xs text-teks leading-relaxed">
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
