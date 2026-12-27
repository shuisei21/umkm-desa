<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $buyer;

    private User $seller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.test',
        ]);
        $this->admin->assignRole('admin');

        $this->buyer = User::factory()->create([
            'name' => 'Rina Pembeli',
            'email' => 'rina@desa.test',
            'phone' => '081200002222',
            'password' => Hash::make('old-password-123'),
            'remember_token' => 'initial-token-value',
        ]);
        $this->buyer->assignRole('pembeli');

        $this->seller = User::factory()->create([
            'name' => 'Ibu Sari',
            'email' => 'sari@umkm.test',
            'phone' => '081234567001',
        ]);
        $this->seller->assignRole('penjual');
    }

    public function test_admin_can_view_registered_users_and_emails(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Daftar Pengguna')
            ->assertSee('Rina Pembeli')
            ->assertSee('rina@desa.test')
            ->assertSee('Ibu Sari')
            ->assertSee('sari@umkm.test');
    }

    public function test_non_admin_cannot_access_admin_users_list(): void
    {
        $this->actingAs($this->buyer)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($this->seller)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_reset_buyer_password_with_audit_log_and_token_rotation(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListUsers::class)
            ->callTableAction('resetPassword', $this->buyer, data: [
                'new_password' => 'baru-aman-2026',
                'new_password_confirmation' => 'baru-aman-2026',
            ])
            ->assertHasNoTableActionErrors();

        $this->buyer->refresh();

        $this->assertTrue(Hash::check('baru-aman-2026', $this->buyer->password));
        $this->assertFalse(Hash::check('old-password-123', $this->buyer->password));
        $this->assertNotSame('initial-token-value', $this->buyer->remember_token);

        // Verify real authentication with old vs. new password
        Auth::logout();
        $this->assertFalse(Auth::attempt([
            'email' => $this->buyer->email,
            'password' => 'old-password-123',
        ]));
        $this->assertTrue(Auth::attempt([
            'email' => $this->buyer->email,
            'password' => 'baru-aman-2026',
        ]));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->buyer->id,
            'actor_id' => $this->admin->id,
            'event' => 'password_reset_by_admin',
        ]);

        $this->assertDatabaseMissing('audit_logs', [
            'user_id' => $this->buyer->id,
            'event' => 'account_unlocked',
        ]);
    }

    public function test_reset_password_preserves_lockout_state_for_locked_users(): void
    {
        $lockedAt = now()->subHour()->startOfSecond();
        $lockedBuyer = User::factory()->create([
            'name' => 'Budi Terkunci',
            'email' => 'budi-locked@desa.test',
            'password' => Hash::make('old-locked-pass'),
            'is_locked' => true,
            'failed_login_count' => 3,
            'locked_at' => $lockedAt,
        ]);
        $lockedBuyer->assignRole('pembeli');

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListUsers::class)
            ->callTableAction('resetPassword', $lockedBuyer, data: [
                'new_password' => 'new-locked-pass-2026',
                'new_password_confirmation' => 'new-locked-pass-2026',
            ])
            ->assertHasNoTableActionErrors();

        $lockedBuyer->refresh();

        $this->assertTrue(Hash::check('new-locked-pass-2026', $lockedBuyer->password));
        $this->assertTrue($lockedBuyer->is_locked);
        $this->assertSame(3, $lockedBuyer->failed_login_count);
        $this->assertTrue($lockedAt->equalTo($lockedBuyer->locked_at));
        $this->assertDatabaseMissing('audit_logs', [
            'user_id' => $lockedBuyer->id,
            'event' => 'account_unlocked',
        ]);
    }

    public function test_reset_password_validates_minimum_length_and_confirmation(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListUsers::class)
            ->callTableAction('resetPassword', $this->buyer, data: [
                'new_password' => 'short',
                'new_password_confirmation' => 'short',
            ])
            ->assertHasTableActionErrors(['new_password']);

        Livewire::test(ListUsers::class)
            ->callTableAction('resetPassword', $this->buyer, data: [
                'new_password' => 'valid-password-1',
                'new_password_confirmation' => 'different-password',
            ])
            ->assertHasTableActionErrors(['new_password_confirmation']);
    }

    public function test_admin_can_filter_users_by_role_and_sort_by_name(): void
    {
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListUsers::class)
            ->filterTable('role', 'penjual')
            ->assertCanSeeTableRecords([$this->seller])
            ->assertCanNotSeeTableRecords([$this->buyer, $this->admin]);

        Livewire::test(ListUsers::class)
            ->sortTable('name', 'asc')
            ->assertCanSeeTableRecords([$this->admin, $this->seller, $this->buyer], inOrder: true);
    }

    public function test_reset_password_action_is_hidden_for_admin_accounts(): void
    {
        $otherAdmin = User::factory()->create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@desa.test',
        ]);
        $otherAdmin->assignRole('admin');

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListUsers::class)
            ->assertTableActionVisible('resetPassword', $this->buyer)
            ->assertTableActionVisible('resetPassword', $this->seller)
            ->assertTableActionHidden('resetPassword', $this->admin)
            ->assertTableActionHidden('resetPassword', $otherAdmin);
    }
}
