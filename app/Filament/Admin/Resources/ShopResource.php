<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ShopResource\Pages;
use App\Models\Shop;
use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShopResource extends Resource
{
    protected static ?string $model = Shop::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen UMKM';

    protected static ?string $navigationLabel = 'Verifikasi UMKM';

    protected static ?string $modelLabel = 'Toko UMKM';

    protected static ?string $pluralModelLabel = 'Daftar Toko UMKM';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $pending = Shop::where('is_verified', false)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Toko')->searchable()->sortable(),
                TextColumn::make('owner.name')->label('Pemilik')->searchable(),
                TextColumn::make('village_name')->label('Desa')->searchable(),
                TextColumn::make('whatsapp_number')->label('WhatsApp'),
                IconColumn::make('is_verified')->label('Terverifikasi')->boolean(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi Toko')
                    ->color('success')
                    ->button()
                    ->visible(fn (Shop $record) => ! $record->is_verified)
                    ->requiresConfirmation()
                    ->action(function (Shop $record) {
                        $record->update([
                            'is_verified' => true,
                            'verified_at' => now(),
                            'is_active' => true,
                        ]);
                        Notification::make()->title("Toko {$record->name} berhasil diverifikasi.")->success()->send();
                    }),
                Action::make('toggleActive')
                    ->label(fn (Shop $record) => $record->is_active ? 'Nonaktifkan' : 'Aktifkan')
                    ->color(fn (Shop $record) => $record->is_active ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->action(fn (Shop $record) => $record->update(['is_active' => ! $record->is_active])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShops::route('/'),
        ];
    }
}
