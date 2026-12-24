<?php

namespace App\Filament\Seller\Pages;

use Filament\Pages\Dashboard;

class SellerDashboard extends Dashboard
{
    protected static ?string $title = 'Dasbor Penjual';

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'lg' => 6,
        ];
    }
}
