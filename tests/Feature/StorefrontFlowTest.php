<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_basic_ecommerce_flow_requires_location_before_buying(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('Granite Tile 60x60 Putih Carrara');

        $product = Product::where('slug', 'granite-tile-60x60-putih-carrara')->firstOrFail();
        $this->get("/produk/{$product->slug}")->assertStatus(200)->assertSee('Langsung Beli');

        $user = User::where('email', 'pembeli@tokokeramik.test')->firstOrFail();

        // User belum punya lokasi -> diarahkan ke /profil saat mencoba beli
        $this->actingAs($user)
            ->post('/keranjang', [
                'product_id' => $product->id,
                'quantity' => 5,
                'action' => 'cart',
            ])
            ->assertRedirect('/profil');

        // User mengisi profil & lokasi (nama, no hp, email, alamat + koordinat peta)
        $this->actingAs($user)
            ->post('/profil', [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '081298765432',
                'address' => 'Jl. Merdeka No. 45, Jakarta Selatan',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
            ])
            ->assertRedirect('/profil');

        $this->assertTrue($user->fresh()->hasLocation());
        $this->assertEquals('https://www.google.com/maps?q=-6.2088,106.8456', $user->fresh()->gmaps_url);

        // Sekarang user bisa tambah keranjang dan checkout
        $this->actingAs($user)
            ->post('/keranjang', [
                'product_id' => $product->id,
                'quantity' => 5,
                'action' => 'cart',
            ])
            ->assertRedirect('/keranjang');

        $this->actingAs($user)->get('/checkout')->assertStatus(200)->assertSee('Lihat di Google Maps');

        $response = $this->actingAs($user)->post('/checkout', [
            'shipping_address' => 'Jl. Merdeka No. 45, Jakarta Selatan',
            'shipping_method' => 'armada_toko',
        ]);

        $response->assertRedirect();
        $orderUrl = $response->headers->get('Location');

        $this->actingAs($user)->get($orderUrl)
            ->assertStatus(200)
            ->assertSee('UNPAID')
            ->assertSee('Buka Titik Pengiriman di Google Maps');

        $this->actingAs($user)->post($orderUrl . '/simulasi-bayar')->assertRedirect($orderUrl);
        $this->actingAs($user)->get($orderUrl)->assertStatus(200)->assertSee('PAID');

        $this->assertEquals(40, $product->fresh()->stock);
    }
}
