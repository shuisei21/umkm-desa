<?php

namespace App\Enums;

enum PaymentMethodType: string
{
    case QrisStatic = 'qris_static';
    case QrisDynamic = 'qris_dynamic';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::QrisStatic => 'QRIS Toko (Statis)',
            self::QrisDynamic => 'QRIS Otomatis (Dinamis)',
            self::Cash => 'Bayar Tunai',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
