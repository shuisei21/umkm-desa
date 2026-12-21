<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_buyer_logout_redirects_to_home(): void
    {
        $buyer = User::factory()->create();
        $buyer->assignRole('pembeli');

        $response = $this->actingAs($buyer)->post('/keluar');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_seller_logout_redirects_to_home(): void
    {
        $seller = User::factory()->create();
        $seller->assignRole('penjual');

        $response = $this->actingAs($seller)->post('/penjual/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_logout_redirects_to_home(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post('/admin/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_custom_filament_pages_render_with_kopdes_styles(): void
    {
        $seller = User::factory()->create();
        $seller->assignRole('penjual');
        Shop::create([
            'user_id' => $seller->id,
            'name' => 'Toko Test',
            'village_name' => 'Desa Test',
            'whatsapp_number' => '081234567890',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->actingAs($seller);
        $this->get('/penjual/shop-settings')->assertOk()->assertSee('kopdes-card', false)->assertSee('kopdes-input', false);
        $this->get('/penjual/seasonal-submissions')->assertOk()->assertSee('kopdes-card', false)->assertSee('kopdes-select', false);
        $this->get('/penjual/pickup-verification')->assertOk()->assertSee('kopdes-card', false)->assertSee('kopdes-input-code', false);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);
        $this->get('/admin/locked-accounts')->assertOk()->assertSee('kopdes-card', false)->assertSee('kopdes-table', false);
    }
}
