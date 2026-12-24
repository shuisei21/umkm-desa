<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Daftar Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Daftar Pengguna';

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi & Keamanan';

    protected static ?int $navigationSort = 7;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(User::query()->with('roles')->latest())
            ->columns([
                ViewColumn::make('avatar')
                    ->label('Foto')
                    ->view('filament.admin.tables.columns.user-avatar'),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Peran')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'admin' => 'Admin Desa',
                        'penjual' => 'Penjual UMKM',
                        'pembeli' => 'Pembeli',
                        default => ucfirst((string) $state),
                    })
                    ->badge(),
                TextColumn::make('is_locked')
                    ->label('Status Akun')
                    ->formatStateUsing(fn (bool $state) => $state ? 'Terkunci' : 'Aktif')
                    ->color(fn (bool $state) => $state ? 'danger' : 'success')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->formatStateUsing(fn ($state) => $state?->locale('id')->translatedFormat('d M Y') ?? '-'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}
