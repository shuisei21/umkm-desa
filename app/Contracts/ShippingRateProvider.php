<?php

namespace App\Contracts;

use App\Models\Shop;

interface ShippingRateProvider
{
    /**
     * Calculate expedition shipping cost in IDR.
     */
    public function calculateRate(Shop $shop, int $totalWeightGrams, ?string $destinationCity = null, ?string $courier = null): int;
}
