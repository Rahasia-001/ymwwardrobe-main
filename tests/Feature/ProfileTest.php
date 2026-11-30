<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_access_profile_page(): void
    {
        $response = $this->get(route('profile.edit'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_profile_page_with_identity_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Ijen No. 12',
            'city' => 'Kota Malang',
            'postal_code' => '65115',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi@example.com');
        $response->assertSee('081234567890');
        $response->assertSee('Jl. Ijen No. 12');
        $response->assertSee('Kota Malang');
        $response->assertSee('65115');
    }

    public function test_user_can_update_profile_identity_and_shipping_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'phone' => null,
            'address' => null,
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'phone' => '08987654321',
            'address' => 'Jl. Veteran No. 10',
            'city' => 'Kota Surabaya',
            'postal_code' => '60111',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('08987654321', $user->phone);
        $this->assertSame('Jl. Veteran No. 10', $user->address);
        $this->assertSame('Kota Surabaya', $user->city);
        $this->assertSame('60111', $user->postal_code);
    }

    public function test_user_can_update_password_from_profile(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password_lama123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password_lama123',
            'password' => 'password_baru456',
            'password_confirmation' => 'password_baru456',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('password_baru456', $user->password));
    }

    public function test_checkout_page_pre_fills_identity_from_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '085512345678',
            'address' => 'Jl. Merdeka No. 99',
            'city' => 'Kota Batu',
            'postal_code' => '65311',
        ]);

        $response = $this->actingAs($user)->get(route('checkout'));

        $response->assertStatus(200);
        $response->assertSee('Siti Aminah');
        $response->assertSee('siti@example.com');
        $response->assertSee('085512345678');
        $response->assertSee('Jl. Merdeka No. 99');
        $response->assertSee('Kota Batu');
        $response->assertSee('65311');
    }

    public function test_user_can_upload_profile_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_user_can_delete_profile_avatar(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.jpg');
        $path = $file->store('avatars', 'public');

        $user = User::factory()->create([
            'avatar' => $path,
        ]);

        $response = $this->actingAs($user)->delete(route('profile.avatar.destroy'));

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNull($user->avatar);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_avatar_upload_validates_image_type_and_size(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $largeFile = UploadedFile::fake()->create('document.pdf', 3000);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'avatar' => $largeFile,
        ]);

        $response->assertSessionHasErrors('avatar');
    }
}
