<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-8">
    <div class="border-b border-[var(--garis)] pb-5">
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">Pesanan saya</h1>
        <p class="text-sm sm:text-[15px] text-redup mt-1.5">Lacak pembayaran, status produksi, kode ambil, dan pengiriman pesanan Anda.</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <a href="{{ route('orders.show', $order->order_number) }}"
               class="block he-card p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-[var(--garis)]">
                    <div>
                        <p class="font-display text-lg font-medium text-teks he-tabular">{{ $order->order_number }}</p>
                        <p class="text-xs text-redup">{{ $order->shop?->name }} — {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-ui.badge tone="sukses">{{ $order->status->label() }}</x-ui.badge>
                        @if($order->payment)
                            <x-ui.badge tone="tunggu">Pembayaran: {{ $order->payment->status->label() }}</x-ui.badge>
                        @endif
                    </div>
                </div>

                <div class="pt-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div class="text-redup flex flex-wrap gap-x-3 gap-y-1">
                        <span class="he-tabular">{{ $order->items->count() }} jenis produk</span>
                        <span>{{ $order->delivery_type->label() }}</span>
                        @if($order->pickup_code)
                            <span class="font-semibold text-hijau he-tabular">Kode ambil: {{ $order->pickup_code }}</span>
                        @endif
                    </div>
                    <p class="font-display text-xl font-medium text-teks he-tabular whitespace-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <div class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-12 text-center space-y-3">
                <p class="font-display text-2xl text-teks">Anda belum memiliki pesanan.</p>
                <a href="{{ route('catalog') }}" class="he-btn he-btn-primary mt-2">
                    Mulai belanja
                </a>
            </div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
