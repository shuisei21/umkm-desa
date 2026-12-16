<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use BackedEnum;
use UnitEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen UMKM';

    protected static ?string $navigationLabel = 'Produk UMKM';

    protected static ?string $modelLabel = 'Produk UMKM';

    protected static ?string $pluralModelLabel = 'Produk UMKM';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Utama Produk')
                ->description('Pilih toko UMKM, kategori, harga, dan stok produk.')
                ->schema([
                    Select::make('shop_id')
                        ->label('Toko UMKM')
                        ->options(fn () => Shop::orderBy('name')->pluck('name', 'id'))
                        ->required()
                        ->searchable(),
                    Select::make('category_id')
                        ->label('Kategori')
                        ->options(fn () => Category::active()->pluck('name', 'id'))
                        ->required()
                        ->searchable(),
                    TextInput::make('name')
                        ->label('Nama Produk')
                        ->required()
                        ->maxLength(160)
                        ->columnSpanFull(),
                    TextInput::make('price')
                        ->label('Harga (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(500)
                        ->required(),
                    TextInput::make('stock')
                        ->label('Stok Tersedia')
                        ->numeric()
                        ->minValue(0)
                        ->default(10)
                        ->required(),
                    TextInput::make('unit')
                        ->label('Satuan')
                        ->placeholder('bungkus / pcs / kg / botol')
                        ->default('pcs')
                        ->required(),
                    TextInput::make('weight_grams')
                        ->label('Berat (gram)')
                        ->numeric()
                        ->default(500)
                        ->required(),
                    Textarea::make('description')
                        ->label('Deskripsi Produk')
                        ->rows(4)
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Foto Produk (Wajib Minimal 1 Gambar)')
                ->description('Setiap produk wajib memiliki minimal 1 foto. Gambar otomatis dikompres agar ringan dibuka pembeli.')
                ->schema([
                    Repeater::make('images')
                        ->label('Daftar Foto Produk')
                        ->relationship('images')
                        ->schema([
                            FileUpload::make('path')
                                ->label('Foto Produk')
                                ->image()
                                ->disk('public')
                                ->directory('products')
                                ->required()
                                ->validationMessages([
                                    'required' => 'File foto produk wajib diunggah.',
                                ]),
                            Toggle::make('is_primary')
                                ->label('Jadikan Foto Utama')
                                ->default(true),
                        ])
                        ->minItems(1)
                        ->maxItems(5)
                        ->defaultItems(1)
                        ->required()
                        ->addActionLabel('Tambah Foto Lainnya')
                        ->orderColumn('sort_order')
                        ->validationMessages([
                            'required' => 'Foto produk wajib diunggah minimal 1 gambar.',
                            'min' => 'Foto produk wajib diunggah minimal 1 gambar.',
                        ])
                        ->columnSpanFull(),
                ]),

            Section::make('Status Produksi & Visibilitas')
                ->schema([
                    Toggle::make('is_made_to_order')
                        ->label('Dibuat Sesuai Pesanan (Pre-Order / Produksi)')
                        ->live(),
                    TextInput::make('production_days')
                        ->label('Estimasi Lama Produksi (Hari)')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(60)
                        ->default(2)
                        ->visible(fn ($get) => (bool) $get('is_made_to_order')),
                    Toggle::make('is_featured')
                        ->label('Tampilkan sebagai Produk Unggulan')
                        ->default(false),
                    Toggle::make('is_active')
                        ->label('Aktif di Katalog')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primary_image_url')
                    ->label('Foto')
                    ->square()
                    ->size(48),
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('shop.name')
                    ->label('Toko UMKM')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(fn ($state) => 'Rp '.number_format((int) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
