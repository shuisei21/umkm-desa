<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Keranjang Belanja')]
class CartPage extends Component
{
    public function increment(int $itemId, int $currentQty, CartService $cartService): void
    {
        $cartService->updateQuantity($itemId, $currentQty + 1);
    }

    public function decrement(int $itemId, int $currentQty, CartService $cartService): void
    {
        $cartService->updateQuantity($itemId, $currentQty - 1);
    }

    public function remove(int $itemId, CartService $cartService): void
    {
        $cartService->removeItem($itemId);
    }

    public function render(CartService $cartService)
    {
        return view('livewire.cart-page', [
            'groupedItems' => $cartService->getItemsGroupedByShop(),
        ]);
    }
}
