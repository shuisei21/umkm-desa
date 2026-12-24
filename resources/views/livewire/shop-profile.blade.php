<div class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-10">
    <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 sm:p-10 space-y-6" style="box-shadow: var(--bayangan-kartu);">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-2">
                <x-ui.badge tone="sukses">UMKM desa terverifikasi</x-ui.badge>
                <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">{{ $shop->name }}</h1>
                <p class="text-sm font-medium text-terakota">{{ $shop->village_name }}</p>
            </div>
            <a href="{{ $shop->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
               class="he-btn he-btn-primary shrink-0">
                Hubungi penjual via WhatsApp
            </a>
        </div>

        @if($shop->story)
            <p class="text-sm sm:text-base text-teks leading-relaxed max-w-3xl">{{ $shop->story }}</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 text-sm">
            <div class="rounded-[12px] bg-krem border border-[var(--garis)] p-5">
                <p class="text-xs font-semibold text-redup mb-1.5">Lokasi dan jam ambil di tempat</p>
                <p class="text-teks">{{ $shop->pickup_address ?: $shop->address }}</p>
                @if($shop->opening_hours)
                    <p class="text-xs text-redup mt-1.5">Jam buka: {{ $shop->opening_hours }}</p>
                @endif
            </div>

            <div class="rounded-[12px] bg-krem border border-[var(--garis)] p-5">
                <p class="text-xs font-semibold text-redup mb-1.5">Metode pengantaran</p>
                <ul class="space-y-1 text-teks">
                    @foreach($shop->deliveryMethods as $dm)
                        <li>{{ $dm->type->label() }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-[12px] bg-krem border border-[var(--garis)] p-5">
                <p class="text-xs font-semibold text-redup mb-1.5">Pembayaran diterima</p>
                <ul class="space-y-1 text-teks">
                    @foreach($shop->paymentMethods as $pm)
                        <li>{{ $pm->method->label() }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="space-y-5">
        <h2 class="font-display text-2xl sm:text-3xl font-medium text-teks">Produk dari {{ $shop->name }} <span class="he-tabular text-redup">({{ $products->count() }})</span></h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-permukaan rounded-[14px] border border-[var(--garis)] p-10 text-center text-sm text-redup">
                    Toko ini belum menambahkan produk aktif.
                </div>
            @endforelse
        </div>
    </section>
</div>
