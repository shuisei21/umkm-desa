<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Review;
use App\Services\ImageCompressionService;
use Illuminate\Support\Facades\Auth;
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
            'proofFile' => ['required', 'image', 'max:5120'],
        ], [
            'proofFile.required' => 'Silakan pilih foto bukti pembayaran.',
            'proofFile.image' => 'File harus berupa gambar.',
            'proofFile.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $payment = $this->order->payment;
        if (! $payment || $payment->method !== PaymentMethodType::QrisStatic) {
            return;
        }

        $path = $compressor->compressAndStore($this->proofFile, 'payment-proofs', maxWidth: 1000, quality: 80);

        $payment->update([
            'proof_image_path' => $path,
            'status' => PaymentStatus::MenungguKonfirmasi,
        ]);

        $this->proofFile = null;
        $this->order->refresh()->load('payment');
        session()->flash('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi penjual.');
    }

    public function confirmReceived(): void
    {
        if (! in_array($this->order->status, [OrderStatus::Dikirim, OrderStatus::DalamPengantaran, OrderStatus::SiapDiambil], true)) {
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
