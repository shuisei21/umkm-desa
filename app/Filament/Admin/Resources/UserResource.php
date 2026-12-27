<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use App\Services\AuditLogService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi & Keamanan';

    protected static ?string $navigationLabel = 'Daftar Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Daftar Pengguna';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('roles');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('roles.name')
                    ->label('Peran')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'admin' => 'Admin Desa',
                        'penjual' => 'Penjual UMKM',
                        'pembeli' => 'Pembeli',
                        default => $state ? ucfirst($state) : '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'admin' => 'danger',
                        'penjual' => 'warning',
                        'pembeli' => 'info',
                        default => 'gray',
                    })
                    ->badge(),
                TextColumn::make('is_locked')
                    ->label('Status Akun')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Terkunci' : 'Aktif')
                    ->color(fn (bool $state): string => $state ? 'danger' : 'success')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->formatStateUsing(fn ($state): string => $state?->locale('id')->translatedFormat('d M Y, H:i') ?? '-')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Peran')
                    ->options([
                        'pembeli' => 'Pembeli',
                        'penjual' => 'Penjual UMKM',
                        'admin' => 'Admin Desa',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $role = $data['value'] ?? null;

                        if (blank($role)) {
                            return $query;
                        }

                        return $query->whereHas('roles', fn (Builder $q) => $q->where('name', $role));
                    }),
            ])
            ->recordActions([
                Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->button()
                    ->visible(fn (User $record): bool => ! $record->hasRole('admin'))
                    ->modalHeading(fn (User $record): string => "Reset Password: {$record->name}")
                    ->modalDescription('Tetapkan kata sandi sementara baru untuk pengguna ini. Kata sandi lama tidak dapat dilihat dan akan langsung diganti.')
                    ->form([
                        TextInput::make('new_password')
                            ->label('Kata Sandi Baru')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8)
                            ->validationMessages([
                                'required' => 'Kata sandi baru wajib diisi.',
                                'min' => 'Kata sandi baru minimal 8 karakter.',
                            ]),
                        TextInput::make('new_password_confirmation')
                            ->label('Konfirmasi Kata Sandi Baru')
                            ->password()
                            ->revealable()
                            ->required()
                            ->same('new_password')
                            ->validationMessages([
                                'required' => 'Konfirmasi kata sandi wajib diisi.',
                                'same' => 'Konfirmasi kata sandi tidak cocok.',
                            ]),
                    ])
                    ->action(function (User $record, array $data): void {
                        // Server-side guard: disallow resetting another admin's password from this list
                        if ($record->hasRole('admin')) {
                            Notification::make()
                                ->title('Kata sandi akun admin tidak dapat direset dari menu ini.')
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->forceFill([
                            'password' => Hash::make($data['new_password']),
                            'remember_token' => Str::random(60),
                        ])->save();

                        app(AuditLogService::class)->record(
                            event: 'password_reset_by_admin',
                            user: $record,
                            actor: Auth::user(),
                            metadata: ['source' => 'admin_users_list'],
                        );

                        Notification::make()
                            ->title("Kata sandi {$record->name} berhasil direset.")
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}
