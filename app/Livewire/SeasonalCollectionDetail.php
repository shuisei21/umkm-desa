<?php

namespace App\Livewire;

use App\Models\SeasonalCollection;
use Livewire\Component;

class SeasonalCollectionDetail extends Component
{
    public SeasonalCollection $collection;

    public function mount(string $slug): void
    {
        $this->collection = SeasonalCollection::query()
            ->currentlyActive()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function render()
    {
        $products = $this->collection->approvedProducts()
            ->with(['images', 'shop', 'category'])
            ->whereHas('shop', fn ($q) => $q->where('is_active', true)->where('is_verified', true))
            ->get();

        return view('livewire.seasonal-collection-detail', [
            'products' => $products,
        ])->title($this->collection->name);
    }
}
