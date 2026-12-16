<?php

namespace App\Services\Shipping;

use App\Contracts\ShippingRateProvider;
use App\Enums\DeliveryType;
use App\Models\Shop;
use Illuminate\Support\Facades\Http;
use Throwable;

class ShippingRateService implements ShippingRateProvider
{
    public function calculateRate(Shop $shop, int $totalWeightGrams, ?string $destinationCity = null, ?string $courier = null): int
    {
        $method = $shop->deliveryMethods()
            ->where('type', DeliveryType::Expedition->value)
            ->first();

        $manualRate = (int) ($method?->flat_rate ?? 15000);
        $apiKey = (string) config('marketplace.shipping.rajaongkir.api_key', '');

        if (! $method?->use_rajaongkir || $apiKey === '' || ! $destinationCity) {
            $kgMultiplier = max(1, (int) ceil($totalWeightGrams / 1000));

            return $manualRate * $kgMultiplier;
        }

        try {
            $response = Http::withHeaders(['key' => $apiKey])
                ->timeout(8)
                ->post(rtrim((string) config('marketplace.shipping.rajaongkir.base_url'), '/').'/cost', [
                    'origin' => '501',
                    'destination' => $destinationCity,
                    'weight' => max(100, $totalWeightGrams),
                    'courier' => $courier ?: 'jne',
                ]);

            if ($response->successful()) {
                $cost = data_get($response->json(), 'rajaongkir.results.0.costs.0.cost.0.value');
                if (is_numeric($cost)) {
                    return (int) $cost;
                }
            }
        } catch (Throwable) {
            // Fallback ke tarif manual penjual
        }

        return $manualRate;
    }
}
