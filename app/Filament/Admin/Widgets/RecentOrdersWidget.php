<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrdersWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Transaksi Terbaru Desa';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->with(['shop', 'payment'])
                    ->latest()
                    ->limit(6)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->weight('bold'),
                TextColumn::make('shop.name')
                    ->label('Toko UMKM'),
                TextColumn::make('recipient_name')
                    ->label('Pembeli'),
                TextColumn::make('delivery_type')
                    ->label('Pengantaran')
                    ->formatStateUsing(fn (DeliveryType $state) => $state->label())
                    ->badge(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp '.number_format((int) $state, 0, ',', '.')),
                TextColumn::make('payment.status')
                    ->label('Pembayaran')
                    ->formatStateUsing(fn (?PaymentStatus $state) => $state?->label() ?? '-')
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                    ->badge(),
            ])
            ->emptyStateHeading('Belum ada transaksi masuk')
            ->emptyStateDescription('Pesanan dari pembeli UMKM desa akan tampil otomatis di sini.');
    }
}
