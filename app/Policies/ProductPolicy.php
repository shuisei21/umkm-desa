<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'penjual']);
    }

    public function view(User $user, Product $product): bool
    {
        return $user->hasRole('admin') || $product->shop?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || ($user->hasRole('penjual') && $user->shop !== null);
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasRole('admin') || $product->shop?->user_id === $user->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasRole('admin') || $product->shop?->user_id === $user->id;
    }
}
