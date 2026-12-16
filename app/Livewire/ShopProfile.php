<?php

namespace App\Livewire;

use App\Models\Shop;
use Livewire\Component;

class ShopProfile extends Component
{
    public Shop $shop;

    public function mount(string $slug): void
    {
        $this->shop = Shop::activeAndVerified()
            ->with([
                'deliveryMethods' => fn ($q) => $q->where('is_enabled', true),
                'deliveryZones' => fn ($q) => $q->where('is_active', true),
                'pickupSlots' => fn ($q) => $q->where('is_active', true),
                'paymentMethods' => fn ($q) => $q->where('is_enabled', true),
            ])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function render()
    {
        $products = $this->shop->products()
            ->where('is_active', true)
            ->with(['images', 'category', 'shop'])
            ->latest()
            ->get();

        return view('livewire.shop-profile', [
            'products' => $products,
        ])->title($this->shop->name);
    }
}
