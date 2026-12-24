<?php

namespace Tests\Feature;

use App\Filament\Pages\ProfilePage as FilamentProfilePage;
use App\Livewire\ProfilePage as BuyerProfilePage;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class UserAvatarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
        config()->set('filesystems.avatar_disk', 'public');
    }

    public function test_guest_cannot_access_buyer_profile_page(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_buyer_can_upload_replace_and_delete_avatar_cropped_to_400x400(): void
    {
        $buyer = User::factory()->create(['name' => 'Rina Pembeli']);
        $buyer->assignRole('pembeli');

        $this->actingAs($buyer);
        $this->assertNull($buyer->avatar_url);
        $this->assertSame('RP', $buyer->initials);

        // Upload rectangular 900x500 JPG -> must crop to 400x400 square
        $firstUpload = UploadedFile::fake()->image('rina.jpg', 900, 500);

        Livewire::test(BuyerProfilePage::class)
            ->set('photo', $firstUpload)
            ->call('savePhoto')
            ->assertHasNoErrors();

        $buyer->refresh();
        $firstPath = $buyer->avatar_path;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $imageInfo = getimagesize(Storage::disk('public')->path($firstPath));
        $this->assertSame(400, $imageInfo[0]);
        $this->assertSame(400, $imageInfo[1]);

        // Replace with PNG -> old file must be deleted
        $secondUpload = UploadedFile::fake()->image('rina-new.png', 600, 800);

        Livewire::test(BuyerProfilePage::class)
            ->set('photo', $secondUpload)
            ->call('savePhoto')
            ->assertHasNoErrors();

        $buyer->refresh();
        $secondPath = $buyer->avatar_path;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Delete avatar -> file deleted and avatar_path cleared
        Livewire::test(BuyerProfilePage::class)
            ->call('deletePhoto')
            ->assertHasNoErrors();

        $buyer->refresh();
        $this->assertNull($buyer->avatar_path);
        $this->assertNull($buyer->getFilamentAvatarUrl());
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_avatar_validation_rejects_oversized_and_invalid_files(): void
    {
        $buyer = User::factory()->create();
        $buyer->assignRole('pembeli');
        $this->actingAs($buyer);

        $tooLarge = UploadedFile::fake()->image('huge.jpg', 800, 800)->size(2500);
        Livewire::test(BuyerProfilePage::class)
            ->set('photo', $tooLarge)
            ->call('savePhoto')
            ->assertHasErrors(['photo']);

        $notImage = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        Livewire::test(BuyerProfilePage::class)
            ->set('photo', $notImage)
            ->call('savePhoto')
            ->assertHasErrors(['photo']);
    }

    public function test_seller_and_admin_can_update_their_own_filament_avatar(): void
    {
        $seller = User::factory()->create(['name' => 'Ibu Sari']);
        $seller->assignRole('penjual');

        $admin = User::factory()->create(['name' => 'Admin Desa']);
        $admin->assignRole('admin');

        // Seller updates own avatar
        $this->actingAs($seller);
        Livewire::test(FilamentProfilePage::class)
            ->set('photo', UploadedFile::fake()->image('seller.webp', 500, 500))
            ->call('savePhoto')
            ->assertHasNoErrors();

        $seller->refresh();
        $admin->refresh();
        $this->assertNotNull($seller->getFilamentAvatarUrl());
        $this->assertNull($admin->avatar_path);

        // Admin updates own avatar
        $this->actingAs($admin);
        Livewire::test(FilamentProfilePage::class)
            ->set('photo', UploadedFile::fake()->image('admin.png', 700, 400))
            ->call('savePhoto')
            ->assertHasNoErrors();

        $admin->refresh();
        $this->assertNotNull($admin->getFilamentAvatarUrl());
        Storage::disk('public')->assertExists($admin->avatar_path);

        // Admin users list renders cleanly
        $this->get('/admin/users')->assertOk()->assertSee('Ibu Sari')->assertSee('Admin Desa');
    }
}
