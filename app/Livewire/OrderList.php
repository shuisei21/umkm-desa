<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pesanan Saya')]
class OrderList extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['shop', 'payment', 'items'])
            ->latest()
            ->paginate(10);

        return view('livewire.order-list', [
            'orders' => $orders,
        ]);
    }
}
