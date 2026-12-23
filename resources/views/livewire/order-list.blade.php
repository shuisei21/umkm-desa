<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-8">
    <div class="border-b border-[rgba(27,26,23,.12)] pb-5">
        <p class="he-eyebrow text-[#2F5D3A] mb-2">Riwayat Transaksi</p>
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17]">Pesanan Saya</h1>
        <p class="text-sm text-[#1B1A17]/70 mt-1.5">Lacak pembayaran, status produksi, kode ambil, dan pengiriman pesanan Anda.</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <a href="{{ route('orders.show', $order->order_number) }}"
               class="block he-card p-5 sm:p-6 hover:border-[#2F5D3A]/60 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-[rgba(27,26,23,.10)]">
                    <div>
                        <p class="font-display text-lg font-medium text-[#1B1A17] he-tabular">{{ $order->order_number }}</p>
                        <p class="text-xs text-[#1B1A17]/65">{{ $order->shop?->name }} &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#2F5D3A]/12 text-[#2F5D3A]">
                            {{ $order->status->label() }}
                        </span>
                        @if($order->payment)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#D9A441]/20 text-[#1B1A17]">
                                Pembayaran: {{ $order->payment->status->label() }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="pt-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div class="text-[#1B1A17]/75">
                        <span class="he-tabular">{{ $order->items->count() }} jenis produk</span> &middot;
                        <span>{{ $order->delivery_type->label() }}</span>
                        @if($order->pickup_code)
                            &middot; <span class="font-semibold text-[#2F5D3A] he-tabular">Kode Ambil: {{ $order->pickup_code }}</span>
                        @endif
                    </div>
                    <p class="font-display text-xl font-medium text-[#0E1F16] he-tabular whitespace-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-12 text-center space-y-3">
                <p class="font-display text-2xl text-[#1B1A17]">Anda belum memiliki pesanan.</p>
                <a href="{{ route('catalog') }}" class="he-btn he-btn-forest mt-2">
                    Mulai Belanja
                </a>
            </div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
