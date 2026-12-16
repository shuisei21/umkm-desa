<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <section class="bg-white rounded-2xl border border-[#E5D3B8] p-6 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex px-2.5 py-1 rounded-full bg-[#EFF7F1] text-[#1B4326] text-xs font-bold">
                    UMKM Desa Terverifikasi
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518]">{{ $shop->name }}</h1>
                <p class="text-sm font-semibold text-[#6F4E37]">{{ $shop->village_name }}</p>
            </div>
            <a href="{{ $shop->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-bold text-sm transition">
                Hubungi Penjual via WhatsApp
            </a>
        </div>

        @if($shop->story)
            <p class="text-sm sm:text-base text-[#533825] leading-relaxed">{{ $shop->story }}</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 text-sm">
            <div class="rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] p-4">
                <p class="font-bold text-[#3A2518] mb-1">Lokasi &amp; Jam Ambil di Tempat</p>
                <p class="text-[#533825]">{{ $shop->pickup_address ?: $shop->address }}</p>
                @if($shop->opening_hours)
                    <p class="text-xs text-[#6F4E37] mt-1">Jam Buka: {{ $shop->opening_hours }}</p>
                @endif
            </div>

            <div class="rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] p-4">
                <p class="font-bold text-[#3A2518] mb-1">Metode Pengantaran</p>
                <ul class="space-y-1 text-[#533825]">
                    @foreach($shop->deliveryMethods as $dm)
                        <li>&bull; {{ $dm->type->label() }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-xl bg-[#FAF6F0] border border-[#E5D3B8] p-4">
                <p class="font-bold text-[#3A2518] mb-1">Pembayaran Diterima</p>
                <ul class="space-y-1 text-[#533825]">
                    @foreach($shop->paymentMethods as $pm)
                        <li>&bull; {{ $pm->method->label() }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <h2 class="text-xl font-extrabold text-[#3A2518]">Produk dari {{ $shop->name }} ({{ $products->count() }})</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-[#E5D3B8] p-8 text-center text-sm text-[#6F4E37]">
                    Toko ini belum menambahkan produk aktif.
                </div>
            @endforelse
        </div>
    </section>
</div>
