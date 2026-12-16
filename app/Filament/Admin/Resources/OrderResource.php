<?php

namespace App\Filament\Admin\Resources;

use App\Actions\Order\ConfirmPaymentAction;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Models\Order;
use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi & Keamanan';

    protected static ?string $navigationLabel = 'Semua Transaksi';

    protected static ?string $modelLabel = 'Transaksi';

    protected static ?string $pluralModelLabel = 'Semua Transaksi Desa';

    protected static ?int $navigationSort = 1;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->label('No. Pesanan')->searchable()->weight('bold'),
                TextColumn::make('shop.name')->label('Toko UMKM')->searchable(),
                TextColumn::make('recipient_name')->label('Pembeli')->searchable(),
                TextColumn::make('delivery_type')->label('Pengantaran')->formatStateUsing(fn (DeliveryType $state) => $state->label())->badge(),
                TextColumn::make('total_amount')->label('Total')->formatStateUsing(fn ($state) => 'Rp '.number_format((int) $state, 0, ',', '.')),
                TextColumn::make('payment.status')->label('Pembayaran')->formatStateUsing(fn (?PaymentStatus $state) => $state?->label() ?? '-')->badge(),
                TextColumn::make('status')->label('Status')->formatStateUsing(fn (OrderStatus $state) => $state->label())->badge(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('adminConfirmPayment')
                    ->label('Konfirmasi Bayar')
                    ->color('success')
                    ->visible(fn (Order $record) => $record->payment && $record->payment->status === PaymentStatus::MenungguKonfirmasi)
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        app(ConfirmPaymentAction::class)->execute($record->payment, Auth::user());
                        Notification::make()->title('Pembayaran dikonfirmasi oleh Admin Desa.')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
        ];
    }
}
