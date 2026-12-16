<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\Shop;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Beranda')]
class HomePage extends Component
{
    public function render()
    {
        $activeCollections = SeasonalCollection::query()
            ->currentlyActive()
            ->with(['approvedProducts' => fn ($q) => $q->with(['images', 'shop'])->take(4)])
            ->orderBy('ends_at')
            ->get();

        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->published()])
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

        return view('livewire.home-page', [
            'activeCollections' => $activeCollections,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'latestShops' => $latestShops,
        ]);
    }
}
