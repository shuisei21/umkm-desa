<?php

namespace Tests\Feature;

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
}
