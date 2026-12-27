<?php

namespace App\Livewire;

use App\Actions\Order\CreateOrderAction;
use App\Contracts\ShippingRateProvider;
use App\Enums\DeliveryType;
use App\Enums\PaymentMethodType;
use App\Models\Shop;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class CheckoutPage extends Component
{
    public Shop $shop;

    public string $delivery_type = 'pickup';

    public ?int $delivery_zone_id = null;

    public ?int $pickup_slot_id = null;

    public string $pickup_date = '';

    public string $courier_name = 'JNE Reguler';

    public string $payment_method = 'cash';

    public string $recipient_name = '';

    public string $recipient_phone = '';

    public string $shipping_address = '';

    public string $buyer_notes = '';

    public function mount(Shop $shop, CartService $cartService): void
    {
        abort_unless($shop->is_active && $shop->is_verified, 404);

        $this->shop = $shop->load([
            'deliveryMethods' => fn ($q) => $q->where('is_enabled', true),
            'deliveryZones' => fn ($q) => $q->where('is_active', true),
            'pickupSlots' => fn ($q) => $q->where('is_active', true),
            'paymentMethods' => fn ($q) => $q->where('is_enabled', true),
        ]);

        $items = $cartService->getItemsGroupedByShop()->get($shop->id);
        if (! $items || $items->isEmpty()) {
            session()->flash('error', 'Keranjang belanja untuk toko ini kosong.');
            $this->redirectRoute('cart');

            return;
        }

        $user = Auth::user();
        $this->recipient_name = (string) ($user?->name ?? '');
        $this->recipient_phone = (string) ($user?->phone ?? '');
        $this->shipping_address = (string) ($user?->address ?? '');
        $this->pickup_date = now()->addDay()->toDateString();

        $firstDelivery = $this->shop->deliveryMethods->first();
        if ($firstDelivery) {
            $this->delivery_type = $firstDelivery->type->value;
        }

        $this->delivery_zone_id = $this->shop->deliveryZones->first()?->id;
        $this->pickup_slot_id = $this->shop->pickupSlots->first()?->id;

        $this->syncValidPaymentMethod();
    }

    public function updatedDeliveryType(): void
    {
        $this->syncValidPaymentMethod();
    }

    protected function syncValidPaymentMethod(): void
    {
        $available = $this->getAvailablePaymentMethods();
        $values = $available->map(fn ($m) => $m->method->value)->all();

        if (! in_array($this->payment_method, $values, true)) {
            $this->payment_method = $values[0] ?? PaymentMethodType::QrisStatic->value;
        }
    }

    public function getAvailablePaymentMethods()
    {
        $supportsCash = DeliveryType::from($this->delivery_type)->supportsCash();

        return $this->shop->paymentMethods->filter(function ($pm) use ($supportsCash) {
            if ($pm->method === PaymentMethodType::Cash && ! $supportsCash) {
                return false;
            }

            return true;
        })->values();
    }

    public function placeOrder(CreateOrderAction $createOrder, CartService $cartService): void
    {
        $this->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'delivery_type' => ['required', 'in:pickup,village_courier,expedition'],
            'payment_method' => ['required', 'in:cash,qris_static,qris_dynamic'],
            'shipping_address' => ['required_unless:delivery_type,pickup', 'nullable', 'string', 'max:500'],
            'pickup_date' => ['required_if:delivery_type,pickup', 'nullable', 'date', 'after_or_equal:today'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'shipping_address.required_unless' => 'Alamat pengantaran wajib diisi.',
            'pickup_date.required_if' => 'Tanggal ambil di tempat wajib dipilih.',
            'pickup_date.after_or_equal' => 'Tanggal ambil di tempat tidak boleh di masa lalu.',
        ]);

        $items = $cartService->getItemsGroupedByShop()->get($this->shop->id, collect());
        $lineItems = $items->map(fn ($item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
        ])->values()->all();

        try {
            $order = $createOrder->execute(Auth::user(), $this->shop, $lineItems, [
                'delivery_type' => $this->delivery_type,
                'delivery_zone_id' => $this->delivery_zone_id,
                'pickup_slot_id' => $this->pickup_slot_id,
                'pickup_date' => $this->pickup_date,
                'courier_name' => $this->courier_name,
                'payment_method' => $this->payment_method,
                'recipient_name' => $this->recipient_name,
                'recipient_phone' => $this->recipient_phone,
                'shipping_address' => $this->shipping_address,
                'buyer_notes' => $this->buyer_notes,
            ]);
        } catch (ValidationException $e) {
            $this->addError('checkout', collect($e->errors())->flatten()->first() ?? 'Gagal memproses pesanan.');

            return;
        }

        $cartService->clearShopItems($this->shop->id);

        session()->flash('success', "Pesanan {$order->order_number} berhasil dibuat!");
        $this->redirectRoute('orders.show', $order->order_number);
    }

    public function render(CartService $cartService, ShippingRateProvider $shippingRate)
    {
        $items = $cartService->getItemsGroupedByShop()->get($this->shop->id, collect());
        $subtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);
        $totalWeight = $items->sum(fn ($item) => $item->product->weight_grams * $item->quantity);

        $shippingCost = 0;
        if ($this->delivery_type === DeliveryType::VillageCourier->value && $this->delivery_zone_id) {
            $shippingCost = (int) ($this->shop->deliveryZones->firstWhere('id', $this->delivery_zone_id)?->fee ?? 0);
        } elseif ($this->delivery_type === DeliveryType::Expedition->value) {
            $shippingCost = $shippingRate->calculateRate($this->shop, (int) $totalWeight);
        }

        return view('livewire.checkout-page', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'totalAmount' => $subtotal + $shippingCost,
            'availablePaymentMethods' => $this->getAvailablePaymentMethods(),
        ])->title('Checkout — '.$this->shop->name);
    }
}
