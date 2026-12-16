<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-5">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-[#3A2518]">Notifikasi</h1>
        <button type="button" wire:click="markAllAsRead" class="text-xs font-bold text-[#2E6F40] hover:underline">
            Tandai semua sudah dibaca
        </button>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <div class="rounded-2xl border p-4 {{ $notification->read_at ? 'bg-white border-[#E5D3B8]' : 'bg-[#EFF7F1] border-[#2E6F40]/40' }}">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-bold text-sm text-[#3A2518]">{{ $notification->data['title'] ?? 'Pembaruan Pesanan' }}</p>
                    <span class="text-[11px] text-[#6F4E37]">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-[#533825] mt-1">{{ $notification->data['message'] ?? '' }}</p>
                @if(! empty($notification->data['order_number']))
                    <a href="{{ route('orders.show', $notification->data['order_number']) }}"
                       class="inline-block mt-2 text-xs font-bold text-[#2E6F40] hover:underline">
                        Lihat Pesanan &rarr;
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-[#E5D3B8] p-8 text-center text-sm text-[#6F4E37]">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>
</div>
