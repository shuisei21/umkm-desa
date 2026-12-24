<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductDetail extends Component
{
    public Product $product;

    public int $quantity = 1;

    public string $selectedImage = '';

    public function mount(string $slug): void
    {
        $this->product = Product::published()
            ->with([
                'images',
                'shop.deliveryMethods',
                'shop.paymentMethods',
                'category',
                'reviews.user',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->selectedImage = $this->product->primary_image_url;
    }

    public function incrementQty(): void
    {
        if ($this->quantity < $this->product->stock) {
            $this->quantity++;
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart(CartService $cartService): void
    {
        if (! Auth::check()) {
            redirect()->setIntendedUrl(route('products.show', $this->product->slug));
            session()->flash('info', 'Silakan masuk terlebih dahulu untuk membeli produk.');
            $this->redirectRoute('login');

            return;
        }

        if ($this->product->stock < 1) {
            session()->flash('error', 'Maaf, stok produk sedang habis.');

            return;
        }

        $cartService->addItem($this->product, $this->quantity);
        session()->flash('success', "Produk \"{$this->product->name}\" ditambahkan ke keranjang.");
        $this->redirectRoute('cart');
    }

    public function render()
    {
        $relatedProducts = Product::published()
            ->with(['images', 'shop'])
            ->where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->take(4)
            ->get();

        return view('livewire.product-detail', [
            'relatedProducts' => $relatedProducts,
        ])->title($this->product->name);
    }
}
