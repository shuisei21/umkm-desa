<div class="max-w-3xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-6">
    <div class="flex items-end justify-between border-b border-[rgba(27,26,23,.12)] pb-5">
        <div>
            <p class="he-eyebrow text-[#2F5D3A] mb-1.5">Pemberitahuan</p>
            <h1 class="font-display text-3xl font-medium text-[#1B1A17]">Notifikasi</h1>
        </div>
        <button type="button" wire:click="markAllAsRead" class="he-underline-link text-xs font-semibold text-[#2F5D3A] min-h-[44px]">
            Tandai semua sudah dibaca
        </button>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <div class="rounded-[14px] border p-5 {{ $notification->read_at ? 'bg-[#FBF7EE] border-[rgba(27,26,23,.12)]' : 'bg-[#2F5D3A]/8 border-[#2F5D3A]/35' }}">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold text-sm text-[#1B1A17]">{{ $notification->data['title'] ?? 'Pembaruan Pesanan' }}</p>
                    <span class="text-[11px] text-[#1B1A17]/55">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-[#1B1A17]/75 mt-1.5 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
                @if(! empty($notification->data['order_number']))
                    <a href="{{ route('orders.show', $notification->data['order_number']) }}"
                       class="he-underline-link mt-2.5 text-xs font-semibold text-[#2F5D3A]">
                        Lihat Pesanan &rarr;
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-10 text-center text-sm text-[#1B1A17]/65">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>
</div>
