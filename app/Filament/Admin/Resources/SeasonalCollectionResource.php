<?php

namespace App\Filament\Admin\Resources;

use App\Enums\SeasonalStatus;
use App\Filament\Admin\Resources\SeasonalCollectionResource\Pages;
use App\Models\SeasonalCollection;
use BackedEnum;
use UnitEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeasonalCollectionResource extends Resource
{
    protected static ?string $model = SeasonalCollection::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    protected static string|UnitEnum|null $navigationGroup = 'Etalase & Promosi';

    protected static ?string $navigationLabel = 'Etalase Musiman';

    protected static ?string $modelLabel = 'Etalase Musiman';

    protected static ?string $pluralModelLabel = 'Etalase Musiman Global';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama Etalase')->required()->maxLength(160),
            Select::make('status')
                ->label('Status')
                ->options(SeasonalStatus::options())
                ->default(SeasonalStatus::Active->value)
                ->required(),
            DateTimePicker::make('starts_at')->label('Tanggal Mulai')->required(),
            DateTimePicker::make('ends_at')->label('Tanggal Berakhir')->required(),
            Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            FileUpload::make('banner_path')
                ->label('Banner Etalase')
                ->image()
                ->disk('public')
                ->directory('seasonal-banners')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Etalase')->searchable(),
                TextColumn::make('starts_at')->label('Mulai')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('ends_at')->label('Berakhir')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (SeasonalStatus $state) => $state->label())
                    ->badge(),
                TextColumn::make('submissions_count')->counts('submissions')->label('Pengajuan Produk'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSeasonalCollections::route('/'),
        ];
    }
}
