<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Katalog Produk UMKM')]
class ProductCatalog extends Component
{
    use WithPagination;

    #[Url(as: 'cari')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $categorySlug = '';

    #[Url(as: 'tipe')]
    public string $productionType = '';

    #[Url(as: 'urut')]
    public string $sort = 'terbaru';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategorySlug(): void
    {
        $this->resetPage();
    }

    public function updatedProductionType(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'categorySlug', 'productionType', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::published()->with(['images', 'shop', 'category']);

        if ($this->search !== '') {
            $term = '%'.$this->search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhereHas('shop', fn ($sq) => $sq->where('name', 'like', $term)->orWhere('village_name', 'like', $term));
            });
        }

        if ($this->categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->categorySlug));
        }

        if ($this->productionType === 'ready') {
            $query->where('is_made_to_order', false);
        } elseif ($this->productionType === 'mto') {
            $query->where('is_made_to_order', true);
        }

        match ($this->sort) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating_avg'),
            default => $query->latest(),
        };

        return view('livewire.product-catalog', [
            'products' => $query->paginate(12),
            'categories' => Category::active()->get(),
        ]);
    }
}
