<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getOrCreateCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = session()->getId();

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(Product $product, int $quantity = 1): CartItem
    {
        $cart = $this->getOrCreateCart();
        $qty = max(1, $quantity);

        $item = $cart->items()->where('product_id', $product->id)->first();
        if ($item) {
            $newQty = min($product->stock, $item->quantity + $qty);
            $item->update(['quantity' => max(1, $newQty)]);

            return $item->refresh();
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'shop_id' => $product->shop_id,
            'quantity' => min(max(1, $qty), max(1, $product->stock)),
        ]);
    }

    public function updateQuantity(int $cartItemId, int $quantity): void
    {
        $cart = $this->getOrCreateCart();
        $item = $cart->items()->with('product')->find($cartItemId);
        if (! $item) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $maxStock = $item->product?->stock ?? $quantity;
        $item->update(['quantity' => min($quantity, max(1, $maxStock))]);
    }

    public function removeItem(int $cartItemId): void
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->where('id', $cartItemId)->delete();
    }

    public function clearShopItems(int $shopId): void
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->where('shop_id', $shopId)->delete();
    }

    public function getItemsGroupedByShop(): Collection
    {
        $cart = $this->getOrCreateCart();

        return $cart->items()
            ->with(['product.images', 'shop'])
            ->get()
            ->filter(fn (CartItem $item) => $item->product !== null && $item->shop !== null)
            ->groupBy('shop_id');
    }
}
