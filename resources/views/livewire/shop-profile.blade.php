<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-10">
    <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 sm:p-10 space-y-6" style="box-shadow: var(--he-shadow-soft);">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-2">
                <span class="inline-flex px-3 py-1 rounded-full bg-[#2F5D3A]/12 text-[#2F5D3A] text-xs font-semibold">
                    UMKM Desa Terverifikasi
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17]">{{ $shop->name }}</h1>
                <p class="text-sm font-medium text-[#1B1A17]/65">{{ $shop->village_name }}</p>
            </div>
            <a href="{{ $shop->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
               class="he-btn he-btn-forest shrink-0">
                Hubungi Penjual via WhatsApp
            </a>
        </div>

        @if($shop->story)
            <p class="text-sm sm:text-base text-[#1B1A17]/80 leading-relaxed max-w-3xl">{{ $shop->story }}</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 text-sm">
            <div class="rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.10)] p-5">
                <p class="he-eyebrow text-[#1B1A17]/55 mb-2">Lokasi &amp; Jam Ambil di Tempat</p>
                <p class="text-[#1B1A17]">{{ $shop->pickup_address ?: $shop->address }}</p>
                @if($shop->opening_hours)
                    <p class="text-xs text-[#1B1A17]/65 mt-1.5">Jam Buka: {{ $shop->opening_hours }}</p>
                @endif
            </div>

            <div class="rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.10)] p-5">
                <p class="he-eyebrow text-[#1B1A17]/55 mb-2">Metode Pengantaran</p>
                <ul class="space-y-1 text-[#1B1A17]">
                    @foreach($shop->deliveryMethods as $dm)
                        <li>&bull; {{ $dm->type->label() }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.10)] p-5">
                <p class="he-eyebrow text-[#1B1A17]/55 mb-2">Pembayaran Diterima</p>
                <ul class="space-y-1 text-[#1B1A17]">
                    @foreach($shop->paymentMethods as $pm)
                        <li>&bull; {{ $pm->method->label() }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="space-y-5">
        <h2 class="font-display text-2xl sm:text-3xl font-medium text-[#1B1A17]">Produk dari {{ $shop->name }} <span class="he-tabular text-[#1B1A17]/55">({{ $products->count() }})</span></h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-10 text-center text-sm text-[#1B1A17]/65">
                    Toko ini belum menambahkan produk aktif.
                </div>
            @endforelse
        </div>
    </section>
</div>
