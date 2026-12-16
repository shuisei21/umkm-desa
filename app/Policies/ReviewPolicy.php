<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function createForOrder(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === OrderStatus::Selesai;
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->hasRole('admin') || $review->user_id === $user->id;
    }
}
