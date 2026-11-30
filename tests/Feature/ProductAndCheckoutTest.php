<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test bahwa halaman detail produk dapat dimuat dengan status 200.
     */
    public function test_product_detail_page_loads_successfully(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/product/'.$product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->formatted_price);
        $response->assertSee('Checkout');
        $response->assertSee('Tambah ke Keranjang');
        $response->assertSee('Panduan Ukuran');
        $response->assertSee('handleAddToCart()', false);
    }

    /**
     * Test bahwa slug yang salah menghasilkan status 404.
     */
    public function test_nonexistent_product_slug_returns_404(): void
    {
        $response = $this->get('/product/slug-yang-tidak-ada');
        $response->assertStatus(404);
    }

    /**
     * Test bahwa tamu (guest) diarahkan ke halaman login saat mengakses checkout.
     */
    public function test_checkout_page_redirects_guest_to_login(): void
    {
        $response = $this->get('/checkout');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test bahwa halaman checkout otomatis memuat data user jika sudah login.
     */
    public function test_checkout_page_prefills_logged_in_user_info(): void
    {
        $user = User::first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->get('/checkout');

        $response->assertStatus(200);
        $response->assertSee('Selesaikan Pesanan Kamu');
        $response->assertSee('Informasi Pelanggan');
        $response->assertSee('Metode Pembayaran');
        $response->assertSee('J&T Express');
        $response->assertSee('renderCheckoutPage()', false);
        $response->assertSee('handleCheckoutSubmit', false);
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    /**
     * Test validasi checkout menolak jika keranjang belanja kosong.
     */
    public function test_checkout_rejects_empty_cart(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/checkout', [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Ijen No. 10',
            'city' => 'Kota Malang',
            'postal_code' => '65115',
            'courier' => 'instan_malang',
            'shipping_cost' => 0,
            'payment_method' => 'transfer_bca',
            'cart_data' => '[]',
        ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test proses pemesanan berhasil membuat order dan item serta mengarah ke invoice.
     */
    public function test_checkout_creates_order_and_redirects_to_success_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'phone' => '08198765432',
        ]);
        $product = Product::first();

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => 2,
            ],
        ]);

        $response = $this->actingAs($user)->post('/checkout', [
            'phone' => '08198765432',
            'shipping_address' => 'Jl. Veteran No. 5',
            'city' => 'Kota Malang',
            'postal_code' => '65145',
            'courier' => 'instan_malang',
            'shipping_cost' => 0,
            'payment_method' => 'transfer_bca',
            'cart_data' => $cartData,
            'notes' => 'Tolong bungkus rapi dengan pita ramah lingkungan',
        ]);

        // Cek order dibuat di database terhubung ke user
        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals(2 * $product->price, $order->total_amount);
        $this->assertCount(1, $order->items);

        $response->assertRedirect(route('checkout.success', $order->order_number));

        // Test akses halaman success/invoice
        $successResponse = $this->get(route('checkout.success', $order->order_number));
        $successResponse->assertStatus(200);
        $successResponse->assertSee($order->order_number);
        $successResponse->assertSee('Siti Rahma');
        $successResponse->assertSee('Bank Central Asia (BCA)');
        $successResponse->assertSee('123-456-7890');
    }
}
