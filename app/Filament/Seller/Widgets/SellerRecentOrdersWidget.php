<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Seller\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Auth;

class SellerRecentOrdersWidget extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = '5 Pesanan Terbaru';

    public static function canView(): bool
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        return $shopId > 0 && Order::where('shop_id', $shopId)->exists();
    }

    public function table(Table $table): Table
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        return $table
            ->query(
                Order::query()
                    ->where('shop_id', $shopId)
                    ->with(['items'])
                    ->latest()
                    ->limit(5)
            )
            ->paginated(false)
            ->recordUrl(fn () => OrderResource::getUrl('index'))
            ->columns([
                TextColumn::make('recipient_name')
                    ->label('Pembeli')
                    ->weight('bold')
                    ->description(fn (Order $record) => $record->order_number),
                TextColumn::make('products_summary')
                    ->label('Produk')
                    ->state(function (Order $record): string {
                        $first = $record->items->first();
                        if (! $first) {
                            return '-';
                        }
                        $extra = $record->items->count() - 1;

                        return $extra > 0
                            ? "{$first->product_name} (+{$extra} lainnya)"
                            : "{$first->product_name} ({$first->quantity}x)";
                    }),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp '.number_format((int) $state, 0, ',', '.')),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                    ->color(fn (OrderStatus $state) => $state->color())
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->formatStateUsing(fn ($state) => $state?->locale('id')->translatedFormat('d M Y, H:i') ?? '-'),
            ]);
    }
}
