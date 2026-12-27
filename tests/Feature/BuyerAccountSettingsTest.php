<?php

namespace Tests\Feature;

use App\Livewire\AccountSettingsPage;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class BuyerAccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->buyer = User::factory()->create([
            'name' => 'Rina Pembeli',
            'email' => 'rina@desa.test',
            'phone' => '081200001111',
            'address' => 'Alamat Lama RT 01',
            'password' => Hash::make('password-lama-123'),
            'remember_token' => 'initial-buyer-token',
        ]);
        $this->buyer->assignRole('pembeli');
    }

    public function test_guest_cannot_access_account_settings(): void
    {
        $this->get(route('account.settings'))->assertRedirect(route('login'));
    }

    public function test_buyer_can_update_profile_and_shipping_address(): void
    {
        $this->actingAs($this->buyer);

        $this->get(route('account.settings'))
            ->assertOk()
            ->assertSee('Akun &amp; Alamat Saya', false);

        Livewire::test(AccountSettingsPage::class)
            ->set('name', 'Rina Wijaya')
            ->set('phone', '081299998888')
            ->set('address', 'Dusun Krajan RT 05 / RW 02, Desa Sukamaju')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $this->buyer->refresh();

        $this->assertSame('Rina Wijaya', $this->buyer->name);
        $this->assertSame('081299998888', $this->buyer->phone);
        $this->assertSame('Dusun Krajan RT 05 / RW 02, Desa Sukamaju', $this->buyer->address);
        $this->assertSame('rina@desa.test', $this->buyer->email);
    }

    public function test_buyer_can_change_password_with_valid_current_password(): void
    {
        $this->actingAs($this->buyer);

        Livewire::test(AccountSettingsPage::class)
            ->set('current_password', 'password-lama-123')
            ->set('password', 'password-baru-456')
            ->set('password_confirmation', 'password-baru-456')
            ->call('updatePassword')
            ->assertHasNoErrors()
            ->assertSet('current_password', '')
            ->assertSet('password', '')
            ->assertSet('password_confirmation', '');

        $this->buyer->refresh();

        $this->assertTrue(Hash::check('password-baru-456', $this->buyer->password));
        $this->assertNotSame('initial-buyer-token', $this->buyer->remember_token);

        Auth::logout();
        $this->assertFalse(Auth::attempt([
            'email' => $this->buyer->email,
            'password' => 'password-lama-123',
        ]));
        $this->assertTrue(Auth::attempt([
            'email' => $this->buyer->email,
            'password' => 'password-baru-456',
        ]));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->buyer->id,
            'actor_id' => $this->buyer->id,
            'event' => 'password_changed_by_user',
        ]);
    }

    public function test_password_change_rejects_wrong_current_password_and_invalid_new_password(): void
    {
        $this->actingAs($this->buyer);

        // Wrong current password
        Livewire::test(AccountSettingsPage::class)
            ->set('current_password', 'salah-total')
            ->set('password', 'password-baru-456')
            ->set('password_confirmation', 'password-baru-456')
            ->call('updatePassword')
            ->assertHasErrors(['current_password']);

        // Same as current password
        Livewire::test(AccountSettingsPage::class)
            ->set('current_password', 'password-lama-123')
            ->set('password', 'password-lama-123')
            ->set('password_confirmation', 'password-lama-123')
            ->call('updatePassword')
            ->assertHasErrors(['password']);

        // Too short & mismatched confirmation
        Livewire::test(AccountSettingsPage::class)
            ->set('current_password', 'password-lama-123')
            ->set('password', 'pendek')
            ->set('password_confirmation', 'beda')
            ->call('updatePassword')
            ->assertHasErrors(['password']);
    }
}
