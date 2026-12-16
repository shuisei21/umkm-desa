<?php

namespace App\Enums;

enum DeliveryType: string
{
    case Expedition = 'expedition';
    case VillageCourier = 'village_courier';
    case Pickup = 'pickup';

    public function label(): string
    {
        return match ($this) {
            self::Expedition => 'Ekspedisi / Paket',
            self::VillageCourier => 'Antar Kurir Desa',
            self::Pickup => 'Ambil di Tempat',
        };
    }

    public function supportsCash(): bool
    {
        return match ($this) {
            self::VillageCourier, self::Pickup => true,
            self::Expedition => false,
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
