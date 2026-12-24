<?php

namespace App\Filament\Seller\Resources;

use App\Actions\Order\AdvanceProductionStageAction;
use App\Actions\Order\ConfirmPaymentAction;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Filament\Seller\Resources\OrderResource\Pages;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Pesanan Masuk';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan Masuk';

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $query = parent::getEloquentQuery()->with(['buyer', 'payment', 'items', 'productionLogs']);

        if ($user && ! $user->hasRole('admin')) {
            $query->where('shop_id', $user->shop?->id ?? 0);
        }

        return $query->latest();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('recipient_name')
                    ->label('Pembeli')
                    ->searchable(),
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
                    ->label('Status Pesanan')
                    ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->multiple()
                    ->options(OrderStatus::options()),
            ])
            ->recordActions([
                // 1. Konfirmasi QRIS Statis
                Action::make('confirmQris')
                    ->label('Konfirmasi QRIS')
                    ->color('success')
                    ->button()
                    ->visible(fn (Order $record) => $record->payment?->method === PaymentMethodType::QrisStatic
                        && $record->payment?->status === PaymentStatus::MenungguKonfirmasi)
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        app(ConfirmPaymentAction::class)->execute($record->payment, Auth::user());
                        Notification::make()->title('Pembayaran QRIS berhasil dikonfirmasi!')->success()->send();
                    }),

                // 2. Tunai Diterima
                Action::make('confirmCash')
                    ->label('Tunai Diterima')
                    ->color('success')
                    ->button()
                    ->visible(fn (Order $record) => $record->payment?->method === PaymentMethodType::Cash
                        && $record->payment?->status !== PaymentStatus::Lunas)
                    ->form(fn (Order $record) => [
                        TextInput::make('paid_amount')
                            ->label('Jumlah Uang Tunai Diterima (Rp)')
                            ->numeric()
                            ->default($record->total_amount)
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data) {
                        app(ConfirmPaymentAction::class)->execute(
                            $record->payment,
                            Auth::user(),
                            (int) $data['paid_amount']
                        );
                        Notification::make()->title('Pembayaran tunai dicatat lunas!')->success()->send();
                    }),

                // 3. Lanjut Tahap Produksi (1-Klik + catatan & foto opsional)
                Action::make('nextStage')
                    ->label(fn (Order $record) => 'Tahap: '.($record->getNextProductionStage()?->name ?? 'Selesai'))
                    ->color('warning')
                    ->button()
                    ->visible(fn (Order $record) => $record->has_mto_items
                        && $record->getNextProductionStage() !== null
                        && ! in_array($record->status, [OrderStatus::MenungguPembayaran, OrderStatus::Selesai, OrderStatus::Dibatalkan], true))
                    ->form([
                        Textarea::make('notes')
                            ->label('Catatan Progres (Opsional)')
                            ->placeholder('Contoh: Adonan sedang dipanggang, siap sore ini'),
                        FileUpload::make('photo_path')
                            ->label('Foto Progres (Opsional)')
                            ->image()
                            ->disk('public')
                            ->directory('production'),
                    ])
                    ->action(function (Order $record, array $data) {
                        $log = app(AdvanceProductionStageAction::class)->execute(
                            order: $record,
                            actor: Auth::user(),
                            notes: $data['notes'] ?? null,
                            photo: $data['photo_path'] ?? null,
                        );

                        if ($log) {
                            Notification::make()->title("Tahap diperbarui ke: {$log->stage_name}")->success()->send();
                        }
                    }),

                // 4. Siap Diambil (Ambil di Tempat)
                Action::make('markReadyPickup')
                    ->label('Siap Diambil')
                    ->color('primary')
                    ->button()
                    ->visible(fn (Order $record) => $record->delivery_type === DeliveryType::Pickup
                        && in_array($record->status, [OrderStatus::Diproses, OrderStatus::Produksi], true))
                    ->action(function (Order $record) {
                        $record->update(['status' => OrderStatus::SiapDiambil]);
                        Notification::make()->title('Status diubah ke Siap Diambil.')->success()->send();
                    }),

                // 5. Dalam Pengantaran (Kurir Desa)
                Action::make('markVillageCourier')
                    ->label('Antar Kurir Desa')
                    ->color('primary')
                    ->button()
                    ->visible(fn (Order $record) => $record->delivery_type === DeliveryType::VillageCourier
                        && in_array($record->status, [OrderStatus::Diproses, OrderStatus::Produksi], true))
                    ->action(function (Order $record) {
                        $record->update(['status' => OrderStatus::DalamPengantaran]);
                        Notification::make()->title('Pesanan sedang diantar kurir desa.')->success()->send();
                    }),

                // 6. Input Resi Ekspedisi
                Action::make('inputTracking')
                    ->label('Input Resi')
                    ->color('primary')
                    ->button()
                    ->visible(fn (Order $record) => $record->delivery_type === DeliveryType::Expedition
                        && in_array($record->status, [OrderStatus::Diproses, OrderStatus::Produksi], true))
                    ->form([
                        TextInput::make('courier_name')
                            ->label('Nama Ekspedisi')
                            ->default(fn (Order $record) => $record->courier_name ?: 'JNE')
                            ->required(),
                        TextInput::make('tracking_number')
                            ->label('Nomor Resi Pengiriman')
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data) {
                        $record->update([
                            'courier_name' => $data['courier_name'],
                            'tracking_number' => $data['tracking_number'],
                            'status' => OrderStatus::Dikirim,
                        ]);
                        Notification::make()->title('Resi berhasil disimpan & pesanan dikirim.')->success()->send();
                    }),

                // 7. Selesaikan Pesanan
                Action::make('completeOrder')
                    ->label('Selesai')
                    ->color('success')
                    ->visible(fn (Order $record) => in_array($record->status, [
                        OrderStatus::SiapDiambil,
                        OrderStatus::DalamPengantaran,
                        OrderStatus::Dikirim,
                    ], true))
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => OrderStatus::Selesai,
                            'completed_at' => now(),
                        ]);
                        Notification::make()->title('Pesanan ditandai selesai.')->success()->send();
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
