<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'penjual', 'pembeli']);
    }

    public function view(User $user, Order $order): bool
    {
        return $user->hasRole('admin')
            || $order->user_id === $user->id
            || $order->shop?->user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasRole('admin') || $order->shop?->user_id === $user->id;
    }

    public function confirmPayment(User $user, Order $order): bool
    {
        return $user->hasRole('admin') || $order->shop?->user_id === $user->id;
    }
}
