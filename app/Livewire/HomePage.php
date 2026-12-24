<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\Shop;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Beranda')]
class HomePage extends Component
{
    public function addToCart(int $productId, CartService $cartService): void
    {
        $product = Product::published()->find($productId);

        if (! Auth::check()) {
            redirect()->setIntendedUrl($product ? route('products.show', $product->slug) : route('home'));
            session()->flash('info', 'Silakan masuk terlebih dahulu untuk membeli produk.');
            $this->redirectRoute('login');

            return;
        }

        if (! $product || $product->stock < 1) {
            session()->flash('error', 'Maaf, stok produk sedang habis.');

            return;
        }

        $cartService->addItem($product, 1);
        session()->flash('success', "\"{$product->name}\" ditambahkan ke keranjang.");
        $this->redirectRoute('cart');
    }

    public function render()
    {
        $activeCollections = SeasonalCollection::query()
            ->currentlyActive()
            ->with(['approvedProducts' => fn ($q) => $q->with(['images', 'shop', 'category'])->take(4)])
            ->orderBy('ends_at')
            ->get();

        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->published()])
            ->with(['products' => fn ($q) => $q->published()->with('images')->take(1)])
            ->get();

        $featuredProducts = Product::published()
            ->with(['images', 'shop', 'category'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $latestShops = Shop::activeAndVerified()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->latest()
            ->take(6)
            ->get();

        $heroProduct = $featuredProducts->firstWhere('slug', '!=', '') ?? null;
        $heroImage = file_exists(public_path('images/hero-desa.webp'))
            ? asset('images/hero-desa.webp')
            : (file_exists(public_path('images/hero-desa.jpg'))
                ? asset('images/hero-desa.jpg')
                : ($heroProduct?->primary_image_url ?? asset('images/products/keranjang-bambu.webp')));

        return view('livewire.home-page', [
            'activeCollections' => $activeCollections,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'latestShops' => $latestShops,
            'heroImage' => $heroImage,
        ]);
    }
}
