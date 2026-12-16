<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518]">Katalog Produk UMKM Desa</h1>
            <p class="text-sm text-[#6F4E37] mt-1">Cari produk rumahan, kerajinan, dan hasil bumi langsung dari warga desa.</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-[#E5D3B8] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="lg:col-span-2">
            <input wire:model.live.debounce.350ms="search" type="search"
                placeholder="Cari keripik, madu, anyaman, nama desa..."
                class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2E6F40]">
        </div>

        <select wire:model.live="categorySlug" class="rounded-xl border border-[#D3B68D] px-3 py-2.5 text-sm bg-white">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select wire:model.live="productionType" class="rounded-xl border border-[#D3B68D] px-3 py-2.5 text-sm bg-white">
            <option value="">Semua Ketersediaan</option>
            <option value="ready">Siap Kirim (Ready Stock)</option>
            <option value="mto">Dibuat Sesuai Pesanan</option>
        </select>

        <select wire:model.live="sort" class="rounded-xl border border-[#D3B68D] px-3 py-2.5 text-sm bg-white">
            <option value="terbaru">Terbaru</option>
            <option value="termurah">Harga Termurah</option>
            <option value="termahal">Harga Termahal</option>
            <option value="rating">Rating Tertinggi</option>
        </select>
    </div>

    {{-- Skeleton saat memuat --}}
    <div wire:loading.flex class="grid grid-cols-2 md:grid-cols-4 gap-4 w-full">
        @for($i = 0; $i < 4; $i++)
            <div class="rounded-2xl bg-white border border-[#E5D3B8] overflow-hidden animate-pulse">
                <div class="aspect-[4/3] bg-[#E5D3B8]/50"></div>
                <div class="p-4 space-y-2">
                    <div class="h-3 w-1/2 bg-[#E5D3B8]/70 rounded"></div>
                    <div class="h-4 w-3/4 bg-[#E5D3B8]/70 rounded"></div>
                    <div class="h-5 w-1/3 bg-[#E5D3B8]/70 rounded mt-3"></div>
                </div>
            </div>
        @endfor
    </div>

    {{-- Daftar Produk --}}
    <div wire:loading.remove>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-[#E5D3B8] p-10 text-center space-y-3">
                    <p class="font-bold text-[#3A2518]">Produk tidak ditemukan.</p>
                    <p class="text-sm text-[#6F4E37]">Coba ubah kata kunci atau filter pencarian Anda.</p>
                    <button wire:click="resetFilters" class="px-4 py-2 rounded-xl bg-[#2E6F40] text-white text-sm font-bold">
                        Reset Filter
                    </button>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
</div>
