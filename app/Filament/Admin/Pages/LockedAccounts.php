<?php

namespace App\Filament\Admin\Pages;

use App\Actions\Auth\UnlockUserAction;
use App\Models\AuditLog;
use App\Models\User;
use BackedEnum;
use UnitEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class LockedAccounts extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi & Keamanan';

    protected static ?string $navigationLabel = 'Akun Terkunci';

    protected static ?string $title = 'Manajemen Akun Terkunci & Audit Log';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $locked = User::where('is_locked', true)->count();

        return $locked > 0 ? (string) $locked : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    protected string $view = 'filament.admin.pages.locked-accounts';

    public array $newPasswords = [];

    public function unlockUser(int $userId, UnlockUserAction $unlockAction): void
    {
        $user = User::find($userId);
        if (! $user) {
            return;
        }

        $newPassword = trim((string) ($this->newPasswords[$userId] ?? ''));
        if ($newPassword !== '' && strlen($newPassword) < 8) {
            Notification::make()->title('Kata sandi baru minimal 8 karakter.')->danger()->send();

            return;
        }

        $unlockAction->execute(
            user: $user,
            actor: Auth::user(),
            newPassword: $newPassword !== '' ? $newPassword : null,
            source: 'admin_panel',
        );

        unset($this->newPasswords[$userId]);

        Notification::make()
            ->title("Akun {$user->name} berhasil dibuka kuncinya".($newPassword !== '' ? ' dan kata sandi telah direset.' : '.'))
            ->success()
            ->send();
    }

    protected function getViewData(): array
    {
        return [
            'lockedUsers' => User::locked()->with('roles')->latest('locked_at')->get(),
            'auditLogs' => AuditLog::with(['user', 'actor'])->latest('created_at')->take(30)->get(),
        ];
    }
}
