<?php

namespace App\Console\Commands;

use App\Actions\Auth\UnlockUserAction;
use App\Models\User;
use Illuminate\Console\Command;

class UnlockUserCommand extends Command
{
    protected $signature = 'user:unlock {email : Alamat email akun yang akan dibuka kuncinya} {--password= : Opsional kata sandi baru untuk akun tersebut}';

    protected $description = 'Buka kunci akun pengguna yang terkunci (termasuk jalur pemulihan darurat untuk Admin Desa)';

    public function handle(UnlockUserAction $unlockUser): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            $this->error("Akun dengan email '{$email}' tidak ditemukan.");

            return self::FAILURE;
        }

        $newPassword = $this->option('password');
        $unlockUser->execute($user, null, is_string($newPassword) ? $newPassword : null, 'artisan_cli');

        $this->info("Akun {$user->name} ({$user->email}) berhasil dibuka kuncinya dan dicatat pada audit_logs.");

        return self::SUCCESS;
    }
}
