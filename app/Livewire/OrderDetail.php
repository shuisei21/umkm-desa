<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Services\ImageCompressionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class OrderDetail extends Component
{
    use WithFileUploads;

    public Order $order;

    public $proofFile = null;

    public array $reviewRatings = [];

    public array $reviewComments = [];

    public function mount(string $orderNumber): void
    {
        $this->order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->with([
                'shop.paymentMethods',
                'items.product',
                'payment',
                'deliveryZone',
                'pickupSlot',
                'productionLogs',
                'reviews',
            ])
            ->firstOrFail();

        foreach ($this->order->items as $item) {
            $this->reviewRatings[$item->product_id] = 5;
            $this->reviewComments[$item->product_id] = '';
        }
    }

    public function uploadPaymentProof(ImageCompressionService $compressor): void
    {
        $this->validate([
            'proofFile' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'proofFile.required' => 'Silakan pilih foto bukti pembayaran.',
            'proofFile.image' => 'File harus berupa gambar.',
            'proofFile.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'proofFile.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $this->order->refresh()->load('payment');
        $payment = $this->order->payment;

        if (! $payment || $payment->method !== PaymentMethodType::QrisStatic) {
            $message = 'Pesanan ini tidak menggunakan pembayaran QRIS statis.';
            $this->addError('order', $message);
            session()->flash('error', $message);

            return;
        }

        if (
            $this->order->status !== OrderStatus::MenungguPembayaran
            || ! in_array($payment->status, [PaymentStatus::Menunggu, PaymentStatus::MenungguKonfirmasi], true)
        ) {
            $message = 'Bukti pembayaran tidak dapat diunggah untuk status pesanan saat ini.';
            $this->addError('order', $message);
            session()->flash('error', $message);

            return;
        }

        $path = $compressor->compressAndStore($this->proofFile, 'payment-proofs', maxWidth: 1000, quality: 80);

        $updated = DB::transaction(function () use ($payment, $path): bool {
            // Urutan lock konsisten: Payment dulu, baru Order
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->first();
            $lockedOrder = Order::whereKey($this->order->id)->lockForUpdate()->first();

            if (
                ! $lockedPayment
                || ! $lockedOrder
                || $lockedPayment->method !== PaymentMethodType::QrisStatic
                || $lockedOrder->status !== OrderStatus::MenungguPembayaran
                || ! in_array($lockedPayment->status, [PaymentStatus::Menunggu, PaymentStatus::MenungguKonfirmasi], true)
            ) {
                return false;
            }

            $lockedPayment->update([
                'proof_image_path' => $path,
                'status' => PaymentStatus::MenungguKonfirmasi,
            ]);

            return true;
        });

        $this->proofFile = null;
        $this->order->refresh()->load('payment');

        if (! $updated) {
            Storage::disk('public')->delete($path);
            $message = 'Bukti pembayaran tidak dapat disimpan karena status pesanan sudah berubah.';
            $this->addError('order', $message);
            session()->flash('error', $message);

            return;
        }

        session()->flash('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi penjual.');
    }

    public function confirmReceived(): void
    {
        $this->order->refresh()->load('payment');

        if (! in_array($this->order->status, [OrderStatus::Dikirim, OrderStatus::DalamPengantaran, OrderStatus::SiapDiambil], true)) {
            $message = 'Pesanan belum berada pada tahap pengantaran atau siap diambil.';
            $this->addError('order', $message);
            session()->flash('error', $message);

            return;
        }

        if ($this->order->payment?->status !== PaymentStatus::Lunas) {
            $message = 'Pesanan belum dapat diselesaikan karena pembayaran belum tercatat lunas oleh penjual.';
            $this->addError('order', $message);
            session()->flash('error', $message);

            return;
        }

        $this->order->update([
            'status' => OrderStatus::Selesai,
            'completed_at' => now(),
        ]);

        $this->order->refresh();
        session()->flash('success', 'Pesanan selesai! Sekarang Anda dapat memberikan ulasan produk.');
    }

    public function submitReview(int $productId): void
    {
        if ($this->order->status !== OrderStatus::Selesai) {
            return;
        }

        $item = $this->order->items->firstWhere('product_id', $productId);
        if (! $item) {
            return;
        }

        $rating = max(1, min(5, (int) ($this->reviewRatings[$productId] ?? 5)));
        $comment = trim((string) ($this->reviewComments[$productId] ?? ''));

        Review::updateOrCreate(
            [
                'order_id' => $this->order->id,
                'product_id' => $productId,
                'user_id' => Auth::id(),
            ],
            [
                'order_item_id' => $item->id,
                'rating' => $rating,
                'comment' => $comment,
                'is_visible' => true,
            ]
        );

        $this->order->refresh()->load('reviews');
        session()->flash('success', 'Terima kasih! Ulasan Anda telah disimpan.');
    }

    public function render()
    {
        $staticQris = $this->order->shop?->paymentMethods
            ->firstWhere('method', PaymentMethodType::QrisStatic);

        return view('livewire.order-detail', [
            'staticQris' => $staticQris,
            'stages' => $this->order->has_mto_items ? $this->order->getApplicableProductionStages() : collect(),
        ])->title('Pesanan '.$this->order->order_number);
    }
}
