<x-filament-panels::page>
    <div class="max-w-xl space-y-6">
        <form wire:submit.prevent="verifyCode" class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
            <h2 class="text-lg font-bold">Masukkan Kode Pengambilan Pembeli</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Minta pembeli menunjukkan kode pengambilan (contoh: <strong>AMB-XXXXX</strong>) saat serah terima di toko Anda.
            </p>

            <div>
                <label class="block text-sm font-semibold mb-1">Kode Pengambilan</label>
                <input type="text" wire:model="pickup_code" required placeholder="AMB-XXXXX"
                    class="w-full rounded-xl border-gray-300 dark:bg-gray-800 text-lg font-bold uppercase tracking-widest">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Uang Tunai Diterima (Opsional, jika bayar tunai)</label>
                <input type="number" wire:model="cash_received" placeholder="Kosongkan untuk pakai nominal pesanan"
                    class="w-full rounded-xl border-gray-300 dark:bg-gray-800 text-sm">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-base">
                Verifikasi &amp; Serahkan Pesanan
            </button>
        </form>

        @if($verifiedOrder)
            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 space-y-1 text-sm">
                <p class="font-extrabold text-base">Serah Terima Berhasil!</p>
                <p>Pesanan: <strong>{{ $verifiedOrder->order_number }}</strong></p>
                <p>Pembeli: <strong>{{ $verifiedOrder->recipient_name }}</strong></p>
                <p>Total: <strong>Rp {{ number_format($verifiedOrder->total_amount, 0, ',', '.') }}</strong></p>
            </div>
        @endif
    </div>
</x-filament-panels::page>
