<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_page(): void
    {
        $this->get('/profil')->assertRedirect('/login');
    }

    public function test_navbar_shows_profile_link_and_removes_standalone_lokasi_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200)
            ->assertSee(route('profile.edit'))
            ->assertDontSee('/lokasi');
    }

    public function test_user_can_view_and_update_profile_and_location(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Lama',
            'email' => 'budi.lama@example.com',
            'google_id' => null,
        ]);

        $this->actingAs($user)
            ->get('/profil')
            ->assertStatus(200)
            ->assertSee('Nama Lengkap')
            ->assertSee('No. Handphone / WhatsApp')
            ->assertSee('E-mail')
            ->assertSee('Lokasi Pengiriman');

        $this->actingAs($user)
            ->post('/profil', [
                'name' => 'Budi Baru',
                'phone' => '081234567890',
                'email' => 'budi.baru@example.com',
                'address' => 'Jl. Sudirman No. 10, Jakarta Pusat',
                'latitude' => -6.21462,
                'longitude' => 106.84513,
            ])
            ->assertRedirect('/profil');

        $fresh = $user->fresh();
        $this->assertEquals('Budi Baru', $fresh->name);
        $this->assertEquals('081234567890', $fresh->phone);
        $this->assertEquals('budi.baru@example.com', $fresh->email);
        $this->assertEquals('Jl. Sudirman No. 10, Jakarta Pusat', $fresh->address);
        $this->assertEquals('https://www.google.com/maps?q=-6.21462,106.84513', $fresh->gmaps_url);
        $this->assertTrue($fresh->hasLocation());
    }

    public function test_google_user_email_cannot_be_overwritten_via_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Google User',
            'email' => 'google.user@gmail.com',
            'google_id' => '1234567890',
        ]);

        $this->actingAs($user)
            ->post('/profil', [
                'name' => 'Google User Updated',
                'phone' => '081299998888',
                'email' => 'hacker@example.com',
                'address' => 'Jl. Thamrin No. 1, Jakarta Pusat',
                'latitude' => -6.1944,
                'longitude' => 106.8229,
            ])
            ->assertRedirect('/profil');

        $fresh = $user->fresh();
        $this->assertEquals('Google User Updated', $fresh->name);
        $this->assertEquals('google.user@gmail.com', $fresh->email);
    }
}
