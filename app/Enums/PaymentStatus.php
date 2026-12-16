<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Menunggu = 'menunggu';
    case MenungguKonfirmasi = 'menunggu_konfirmasi';
    case Lunas = 'lunas';
    case Gagal = 'gagal';
    case Kedaluwarsa = 'kedaluwarsa';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu Pembayaran',
            self::MenungguKonfirmasi => 'Menunggu Konfirmasi',
            self::Lunas => 'Lunas',
            self::Gagal => 'Gagal',
            self::Kedaluwarsa => 'Kedaluwarsa',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Menunggu => 'warning',
            self::MenungguKonfirmasi => 'info',
            self::Lunas => 'success',
            self::Gagal, self::Kedaluwarsa => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
