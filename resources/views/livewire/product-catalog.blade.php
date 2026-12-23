<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[rgba(27,26,23,.12)] pb-6">
        <div>
            <p class="he-eyebrow text-[#2F5D3A] mb-2">Arsip Karya Desa</p>
            <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17]">Katalog Produk UMKM Desa</h1>
            <p class="text-sm text-[#1B1A17]/70 mt-2">Cari produk rumahan, kerajinan, dan hasil bumi langsung dari warga desa.</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3" style="box-shadow: var(--he-shadow-soft);">
        <div class="lg:col-span-2">
            <input wire:model.live.debounce.350ms="search" type="search"
                placeholder="Cari keripik, madu, anyaman, nama desa..."
                class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/50 px-3.5 py-2.5 text-sm text-[#1B1A17] placeholder:text-[#1B1A17]/45 focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
        </div>

        <select wire:model.live="categorySlug" class="min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2.5 text-sm bg-[#FBF7EE] text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select wire:model.live="productionType" class="min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2.5 text-sm bg-[#FBF7EE] text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
            <option value="">Semua Ketersediaan</option>
            <option value="ready">Siap Kirim (Ready Stock)</option>
            <option value="mto">Dibuat Sesuai Pesanan</option>
        </select>

        <select wire:model.live="sort" class="min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.16)] px-3 py-2.5 text-sm bg-[#FBF7EE] text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]">
            <option value="terbaru">Terbaru</option>
            <option value="termurah">Harga Termurah</option>
            <option value="termahal">Harga Termahal</option>
            <option value="rating">Rating Tertinggi</option>
        </select>
    </div>

    {{-- Skeleton saat memuat --}}
    <div wire:loading.flex class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 w-full">
        @for($i = 0; $i < 4; $i++)
            <div class="rounded-[14px] bg-[#FBF7EE] border border-[rgba(27,26,23,.12)] overflow-hidden animate-pulse">
                <div class="aspect-[4/5] bg-[#1B1A17]/10"></div>
                <div class="p-4 space-y-2.5">
                    <div class="h-3 w-1/2 bg-[#1B1A17]/10 rounded"></div>
                    <div class="h-4 w-3/4 bg-[#1B1A17]/10 rounded"></div>
                    <div class="h-5 w-1/3 bg-[#1B1A17]/10 rounded mt-3"></div>
                </div>
            </div>
        @endfor
    </div>

    {{-- Daftar Produk --}}
    <div wire:loading.remove>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-12 text-center space-y-3">
                    <p class="font-display text-xl text-[#1B1A17]">Produk tidak ditemukan.</p>
                    <p class="text-sm text-[#1B1A17]/70">Coba ubah kata kunci atau filter pencarian Anda.</p>
                    <button wire:click="resetFilters" class="he-btn he-btn-forest mt-2">
                        Reset Filter
                    </button>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </div>
</div>
