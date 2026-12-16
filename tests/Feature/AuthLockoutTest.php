<?php

namespace Tests\Feature;

use App\Actions\Auth\UnlockUserAction;
use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLockoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_account_locks_after_three_consecutive_failed_logins_and_rejects_correct_password(): void
    {
        $user = User::factory()->create([
            'email' => 'pembeli@desa.test',
            'password' => Hash::make('rahasia123'),
        ]);
        $user->assignRole('pembeli');

        // Percobaan gagal ke-1 & ke-2: pesan generik, belum terkunci
        for ($i = 1; $i <= 2; $i++) {
            $response = $this->post('/masuk', [
                'email' => 'pembeli@desa.test',
                'password' => 'salah-terus',
            ]);

            $response->assertSessionHasErrors('email');
            $this->assertEquals(
                config('marketplace.auth.invalid_credentials_message'),
                session('errors')->first('email')
            );
            $user->refresh();
            $this->assertSame($i, $user->failed_login_count);
            $this->assertFalse($user->is_locked);
        }

        // Percobaan gagal ke-3: akun terkunci + pesan khusus
        $thirdResponse = $this->post('/masuk', [
            'email' => 'pembeli@desa.test',
            'password' => 'salah-ketiga',
        ]);

        $thirdResponse->assertSessionHasErrors('email');
        $this->assertEquals(
            'Akun terkunci. Hubungi admin desa untuk membuka akses.',
            session('errors')->first('email')
        );

        $user->refresh();
        $this->assertSame(3, $user->failed_login_count);
        $this->assertTrue($user->is_locked);
        $this->assertNotNull($user->locked_at);

        // Audit log mencatat gagal login dan penguncian akun
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => 'account_locked',
        ]);
        $this->assertSame(3, AuditLog::where('user_id', $user->id)->where('event', 'login_failed')->count());

        // Login dengan password BENAR tetap ditolak karena akun terkunci
        $lockedAttempt = $this->post('/masuk', [
            'email' => 'pembeli@desa.test',
            'password' => 'rahasia123',
        ]);
        $lockedAttempt->assertSessionHasErrors('email');
        $this->assertEquals(
            'Akun terkunci. Hubungi admin desa untuk membuka akses.',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_unregistered_email_returns_generic_error_without_leaking_existence(): void
    {
        $response = $this->post('/masuk', [
            'email' => 'tidak-terdaftar@desa.test',
            'password' => 'sembarang',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertEquals(
            config('marketplace.auth.invalid_credentials_message'),
            session('errors')->first('email')
        );
    }

    public function test_successful_login_resets_failed_login_counter(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@desa.test',
            'password' => Hash::make('rahasia123'),
            'failed_login_count' => 2,
        ]);
        $user->assignRole('pembeli');

        $response = $this->post('/masuk', [
            'email' => 'reset@desa.test',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertSame(0, $user->failed_login_count);
        $this->assertFalse($user->is_locked);
    }

    public function test_admin_and_artisan_command_can_unlock_account_and_log_audit(): void
    {
        $admin = User::factory()->create(['email' => 'admin@desa.test']);
        $admin->assignRole('admin');

        $lockedUser = User::factory()->create([
            'email' => 'terkunci@desa.test',
            'password' => Hash::make('rahasia123'),
            'failed_login_count' => 3,
            'is_locked' => true,
            'locked_at' => now(),
        ]);
        $lockedUser->assignRole('pembeli');

        // Buka kunci oleh admin via action
        app(UnlockUserAction::class)->execute($lockedUser, $admin);
        $lockedUser->refresh();
        $this->assertFalse($lockedUser->is_locked);
        $this->assertSame(0, $lockedUser->failed_login_count);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $lockedUser->id,
            'actor_id' => $admin->id,
            'event' => 'account_unlocked',
        ]);

        // Uji jalur pemulihan CLI untuk admin yang terkunci
        $admin->forceFill(['is_locked' => true, 'failed_login_count' => 3, 'locked_at' => now()])->save();
        $exitCode = Artisan::call('user:unlock', ['email' => 'admin@desa.test']);
        $this->assertSame(0, $exitCode);

        $admin->refresh();
        $this->assertFalse($admin->is_locked);
        $this->assertSame(0, $admin->failed_login_count);
    }
}
