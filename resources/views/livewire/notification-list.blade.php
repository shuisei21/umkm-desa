<div class="max-w-3xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-6">
    <div class="flex items-end justify-between border-b border-[var(--garis)] pb-5">
        <h1 class="font-display text-3xl font-medium text-teks">Notifikasi</h1>
        <button type="button" wire:click="markAllAsRead" class="he-underline-link text-sm font-medium text-hijau min-h-[44px] cursor-pointer">
            Tandai semua sudah dibaca
        </button>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <div class="rounded-[14px] border p-5 {{ $notification->read_at ? 'bg-permukaan border-[var(--garis)]' : 'bg-permukaan border-hijau' }}">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold text-sm text-teks">{{ $notification->data['title'] ?? 'Pembaruan pesanan' }}</p>
                    <span class="text-xs text-redup">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-redup mt-1.5 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
                @if(! empty($notification->data['order_number']))
                    <a href="{{ route('orders.show', $notification->data['order_number']) }}"
                       class="he-underline-link mt-2.5 text-sm font-medium text-hijau">
                        Lihat pesanan
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-10 text-center text-sm text-redup">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>
</div>
