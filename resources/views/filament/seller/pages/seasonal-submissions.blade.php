<x-filament-panels::page>
    <div class="space-y-6">
        <form wire:submit.prevent="submitProduct" class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
            <h2 class="text-lg font-bold">Ajukan Produk ke Etalase Musiman Global</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Satu produk dapat diajukan ke beberapa etalase musiman sekaligus. Produk akan tampil setelah disetujui Admin Desa.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Pilih Etalase Musiman</label>
                    <select wire:model="selectedCollectionId" class="w-full rounded-xl border-gray-300 dark:bg-gray-800 text-sm">
                        <option value="">-- Pilih Etalase --</option>
                        @foreach($collections as $col)
                            <option value="{{ $col->id }}">{{ $col->name }} ({{ $col->starts_at->format('d/m') }} - {{ $col->ends_at->format('d/m/Y') }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Pilih Produk Anda</label>
                    <select wire:model="selectedProductId" class="w-full rounded-xl border-gray-300 dark:bg-gray-800 text-sm">
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                Ajukan Produk
            </button>
        </form>

        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-3">
            <h2 class="text-lg font-bold">Riwayat Pengajuan Produk Anda</h2>
            <div class="divide-y text-sm">
                @forelse($submissions as $sub)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold">{{ $sub->product?->name }}</p>
                            <p class="text-xs text-gray-500">Etalase: {{ $sub->seasonalCollection?->name }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $sub->approval_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($sub->approval_status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ match($sub->approval_status) { 'approved' => 'Disetujui', 'rejected' => 'Ditolak', default => 'Menunggu Persetujuan' } }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 py-2">Belum ada pengajuan produk ke etalase musiman.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>
