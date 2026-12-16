<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518]">Pesanan Saya</h1>
        <p class="text-sm text-[#6F4E37] mt-1">Lacak pembayaran, status produksi, kode ambil, dan pengiriman pesanan Anda.</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <a href="{{ route('orders.show', $order->order_number) }}"
               class="block bg-white rounded-2xl border border-[#E5D3B8] p-5 hover:border-[#2E6F40] transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E5D3B8]/60">
                    <div>
                        <p class="font-extrabold text-sm sm:text-base text-[#3A2518]">{{ $order->order_number }}</p>
                        <p class="text-xs text-[#6F4E37]">{{ $order->shop?->name }} &middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#EFF7F1] text-[#1B4326]">
                            {{ $order->status->label() }}
                        </span>
                        @if($order->payment)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                Pembayaran: {{ $order->payment->status->label() }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div class="text-[#533825]">
                        <span>{{ $order->items->count() }} jenis produk</span> &middot;
                        <span>{{ $order->delivery_type->label() }}</span>
                        @if($order->pickup_code)
                            &middot; <span class="font-bold text-[#2E6F40]">Kode Ambil: {{ $order->pickup_code }}</span>
                        @endif
                    </div>
                    <p class="font-extrabold text-[#2E6F40]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <div class="bg-white rounded-2xl border border-[#E5D3B8] p-10 text-center space-y-3">
                <p class="font-bold text-[#3A2518]">Anda belum memiliki pesanan.</p>
                <a href="{{ route('catalog') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-[#2E6F40] text-white font-bold text-sm">
                    Mulai Belanja
                </a>
            </div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
