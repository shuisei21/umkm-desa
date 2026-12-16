<?php

namespace App\Enums;

enum OrderStatus: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case Diproses = 'diproses';
    case Produksi = 'produksi';
    case SiapDiambil = 'siap_diambil';
    case DalamPengantaran = 'dalam_pengantaran';
    case Dikirim = 'dikirim';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::Diproses => 'Diproses Penjual',
            self::Produksi => 'Dalam Produksi',
            self::SiapDiambil => 'Siap Diambil',
            self::DalamPengantaran => 'Dalam Pengantaran Kurir Desa',
            self::Dikirim => 'Dikirim Ekspedisi',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'warning',
            self::Diproses, self::Produksi => 'info',
            self::SiapDiambil, self::DalamPengantaran, self::Dikirim => 'primary',
            self::Selesai => 'success',
            self::Dibatalkan => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
