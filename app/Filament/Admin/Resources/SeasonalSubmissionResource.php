<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SeasonalSubmissionResource\Pages;
use App\Models\SeasonalCollectionProduct;
use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SeasonalSubmissionResource extends Resource
{
    protected static ?string $model = SeasonalCollectionProduct::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-check-badge';

    protected static string|UnitEnum|null $navigationGroup = 'Etalase & Promosi';

    protected static ?string $navigationLabel = 'Persetujuan Etalase';

    protected static ?string $modelLabel = 'Pengajuan Produk Etalase';

    protected static ?string $pluralModelLabel = 'Persetujuan Produk Etalase';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $pending = SeasonalCollectionProduct::where('approval_status', 'pending')->count();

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
                TextColumn::make('seasonalCollection.name')->label('Etalase Musiman')->searchable(),
                TextColumn::make('product.name')->label('Produk')->searchable(),
                TextColumn::make('product.shop.name')->label('Toko UMKM'),
                TextColumn::make('approval_status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => 'Menunggu',
                    }),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->button()
                    ->visible(fn (SeasonalCollectionProduct $record) => $record->approval_status !== 'approved')
                    ->action(function (SeasonalCollectionProduct $record) {
                        $record->update([
                            'approval_status' => 'approved',
                            'approved_by' => Auth::id(),
                            'approved_at' => now(),
                            'rejection_note' => null,
                        ]);
                        Notification::make()->title('Produk disetujui tampil di etalase musiman.')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->visible(fn (SeasonalCollectionProduct $record) => $record->approval_status !== 'rejected')
                    ->form([
                        Textarea::make('rejection_note')->label('Alasan Penolakan')->required(),
                    ])
                    ->action(function (SeasonalCollectionProduct $record, array $data) {
                        $record->update([
                            'approval_status' => 'rejected',
                            'approved_by' => Auth::id(),
                            'rejection_note' => $data['rejection_note'],
                        ]);
                        Notification::make()->title('Pengajuan produk ditolak.')->warning()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSeasonalSubmissions::route('/'),
        ];
    }
}
