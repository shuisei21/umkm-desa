<?php

namespace App\Filament\Seller\Resources;

use App\Filament\Seller\Resources\ProductionStageResource\Pages;
use App\Models\Product;
use App\Models\ProductionStage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ProductionStageResource extends Resource
{
    protected static ?string $model = ProductionStage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Tahapan Produksi';

    protected static ?string $modelLabel = 'Tahap Produksi';

    protected static ?string $pluralModelLabel = 'Tahapan Produksi';

    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $query = parent::getEloquentQuery()->orderBy('product_id')->orderBy('sort_order');

        if ($user && ! $user->hasRole('admin')) {
            $query->where('shop_id', $user->shop?->id ?? 0);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Tahap Produksi')
                ->placeholder('Contoh: Penjemuran / Pengemasan')
                ->required(),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(1)
                ->required(),
            Select::make('product_id')
                ->label('Khusus Produk (Kosongkan untuk Template Toko)')
                ->options(fn () => Product::where('shop_id', Auth::user()?->shop?->id ?? 0)->pluck('name', 'id'))
                ->nullable()
                ->searchable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                TextColumn::make('name')->label('Nama Tahap')->searchable(),
                TextColumn::make('product.name')
                    ->label('Berlaku Untuk')
                    ->placeholder('Template Seluruh Toko')
                    ->badge(),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageProductionStages::route('/'),
        ];
    }
}
