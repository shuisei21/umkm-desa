<x-filament-panels::page>
    <div class="kopdes-stack kopdes-narrow">
        <form wire:submit.prevent="verifyCode" class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Masukkan Kode Pengambilan Pembeli</h2>
                <p class="kopdes-card-desc">
                    Minta pembeli menunjukkan kode pengambilan (contoh: <strong>AMB-XXXXX</strong>) saat serah terima di toko Anda.
                </p>
            </div>

            <div class="kopdes-stack">
                <div class="kopdes-field">
                    <label class="kopdes-label">Kode Pengambilan</label>
                    <input type="text" wire:model="pickup_code" required placeholder="AMB-XXXXX" class="kopdes-input kopdes-input-code">
                </div>

                <div class="kopdes-field">
                    <label class="kopdes-label">Uang Tunai Diterima (Opsional, jika bayar tunai)</label>
                    <input type="number" wire:model="cash_received" placeholder="Kosongkan untuk pakai nominal pesanan" class="kopdes-input" min="0" step="500">
                </div>

                <button type="submit" class="kopdes-btn kopdes-btn-emerald kopdes-btn-block">
                    Verifikasi &amp; Serahkan Pesanan
                </button>
            </div>
        </form>

        @if($verifiedOrder)
            <div class="kopdes-alert kopdes-alert-success">
                <p style="font-weight: 800; font-size: 15px; margin: 0 0 6px 0;">Serah Terima Berhasil!</p>
                <p style="margin: 2px 0;">Pesanan: <strong>{{ $verifiedOrder->order_number }}</strong></p>
                <p style="margin: 2px 0;">Pembeli: <strong>{{ $verifiedOrder->recipient_name }}</strong></p>
                <p style="margin: 2px 0;">Total: <strong>Rp {{ number_format($verifiedOrder->total_amount, 0, ',', '.') }}</strong></p>
            </div>
        @endif
    </div>
</x-filament-panels::page>
