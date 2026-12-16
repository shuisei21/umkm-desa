<?php

namespace App\Policies;

use App\Models\SeasonalCollection;
use App\Models\User;

class SeasonalCollectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'penjual']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, SeasonalCollection $collection): bool
    {
        return $user->hasRole('admin') || (! $collection->is_global && $collection->shop?->user_id === $user->id);
    }

    public function delete(User $user, SeasonalCollection $collection): bool
    {
        return $user->hasRole('admin');
    }

    public function approveProducts(User $user, SeasonalCollection $collection): bool
    {
        return $user->hasRole('admin');
    }
}
