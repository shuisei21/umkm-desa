<div class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[var(--garis)] pb-5">
        <div>
            <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">Katalog produk UMKM desa</h1>
            <p class="text-sm sm:text-[15px] text-redup mt-1.5">Cari produk rumahan, kerajinan, dan hasil bumi langsung dari warga desa.</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3" style="box-shadow: var(--bayangan-kartu);">
        <div class="lg:col-span-2">
            <input wire:model.live.debounce.350ms="search" type="search"
                placeholder="Cari keripik, madu, anyaman, nama desa"
                class="he-input">
        </div>

        <select wire:model.live="categorySlug" class="he-input bg-permukaan">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select wire:model.live="productionType" class="he-input bg-permukaan">
            <option value="">Semua ketersediaan</option>
            <option value="ready">Siap kirim</option>
            <option value="mto">Dibuat sesuai pesanan</option>
        </select>

        <select wire:model.live="sort" class="he-input bg-permukaan">
            <option value="terbaru">Terbaru</option>
            <option value="termurah">Harga termurah</option>
            <option value="termahal">Harga termahal</option>
            <option value="rating">Rating tertinggi</option>
        </select>
    </div>

    {{-- Skeleton saat memuat (mempertahankan struktur grid tanpa layout jump) --}}
    <div wire:loading wire:target="search,categorySlug,productionType,sort,resetFilters,gotoPage,nextPage,previousPage" class="w-full">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5 w-full">
            @for($i = 0; $i < 4; $i++)
                <div class="rounded-[14px] bg-permukaan border border-[var(--garis)] overflow-hidden he-skeleton-pulse">
                    <div class="aspect-[4/5] bg-krem"></div>
                    <div class="p-4 space-y-2.5">
                        <div class="h-3 w-1/2 bg-krem rounded"></div>
                        <div class="h-4 w-3/4 bg-krem rounded"></div>
                        <div class="h-5 w-1/3 bg-krem rounded mt-3"></div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    {{-- Daftar Produk --}}
    <div wire:loading.remove wire:target="search,categorySlug,productionType,sort,resetFilters,gotoPage,nextPage,previousPage">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
            @forelse($products as $product)
                <x-product-card wire:key="catalog-product-{{ $product->id }}" :product="$product" />
            @empty
                <div class="col-span-full bg-permukaan rounded-[14px] border border-[var(--garis)] p-12 text-center space-y-3">
                    <p class="font-display text-xl text-teks">Produk tidak ditemukan.</p>
                    <p class="text-sm text-redup">Coba ubah kata kunci atau filter pencarian Anda.</p>
                    <button wire:click="resetFilters" class="he-btn he-btn-primary mt-2">
                        Reset filter
                    </button>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </div>
</div>
