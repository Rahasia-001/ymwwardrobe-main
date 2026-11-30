<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RajaOngkirShippingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test endpoint daftar provinsi mengembalikan data yang valid.
     */
    public function test_shipping_provinces_endpoint_returns_success(): void
    {
        $response = $this->getJson(route('shipping.provinces'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'is_live',
            'data' => [
                '*' => ['province_id', 'province'],
            ],
        ]);

        $provinces = $response->json('data');
        $this->assertNotEmpty($provinces);

        // Pastikan Jawa Timur dan DKI Jakarta ada dalam data
        $provinceNames = array_column($provinces, 'province');
        $this->assertContains('Jawa Timur', $provinceNames);
        $this->assertContains('DKI Jakarta', $provinceNames);
    }

    /**
     * Test endpoint kota/kabupaten mengembalikan data terfilter berdasarkan ID provinsi.
     */
    public function test_shipping_cities_endpoint_filters_by_province(): void
    {
        // Province ID 11 = Jawa Timur
        $response = $this->getJson(route('shipping.cities', ['province_id' => 11]));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $cities = $response->json('data');
        $this->assertNotEmpty($cities);

        $cityNames = array_column($cities, 'city_name');
        $this->assertContains('Malang', $cityNames);
        $this->assertContains('Surabaya', $cityNames);
    }

    /**
     * Test kalkulasi ongkir ke Malang Raya menyertakan kurir lokal gratis.
     */
    public function test_shipping_calculation_for_malang_includes_free_local_delivery(): void
    {
        // 256 = Kota Malang
        $response = $this->postJson(route('shipping.calculate'), [
            'destination_city_id' => 256,
            'weight' => 1000,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $services = $response->json('data');
        $this->assertNotEmpty($services);

        // Opsi lokal Malang gratis harus tersedia
        $codes = array_column($services, 'code');
        $this->assertContains('instan_malang', $codes);

        $localCourier = collect($services)->firstWhere('code', 'instan_malang');
        $this->assertEquals(0, $localCourier['cost']);
        $this->assertTrue($localCourier['is_free']);
    }

    /**
     * Test kalkulasi ongkir ke kota lain memiliki tarif pengiriman berbayar.
     */
    public function test_shipping_calculation_for_jakarta_calculates_paid_rates(): void
    {
        // 152 = Jakarta Pusat
        $response = $this->postJson(route('shipping.calculate'), [
            'destination_city_id' => 152,
            'weight' => 1000,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $services = $response->json('data');
        $this->assertNotEmpty($services);

        foreach ($services as $service) {
            $this->assertGreaterThan(0, $service['cost']);
            $this->assertFalse($service['is_free']);
        }
    }

    /**
     * Test integrasi live API RajaOngkir menggunakan Http::fake().
     */
    public function test_live_rajaongkir_api_integration_with_http_fake(): void
    {
        Config::set('services.rajaongkir.api_key', 'test_dummy_key_rajaongkir');
        Config::set('services.rajaongkir.base_url', 'https://api.rajaongkir.com/starter/');
        Config::set('services.rajaongkir.origin', '256');

        Http::fake([
            'https://api.rajaongkir.com/starter/cost' => Http::response([
                'rajaongkir' => [
                    'query' => [
                        'origin' => '256',
                        'destination' => '152',
                        'weight' => 1000,
                        'courier' => 'jne',
                    ],
                    'status' => [
                        'code' => 200,
                        'description' => 'OK',
                    ],
                    'results' => [
                        [
                            'code' => 'jne',
                            'name' => 'Jalur Nugraha Ekakurir (JNE)',
                            'costs' => [
                                [
                                    'service' => 'REG',
                                    'description' => 'Layanan Reguler',
                                    'cost' => [
                                        [
                                            'value' => 19000,
                                            'etd' => '1-2',
                                            'note' => '',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('shipping.calculate'), [
            'destination_city_id' => '152',
            'weight' => 1000,
            'couriers' => ['jne'],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'is_live' => true,
        ]);

        $services = $response->json('data');
        $jneReg = collect($services)->firstWhere('code', 'jne_reg');

        $this->assertNotNull($jneReg);
        $this->assertEquals(19000, $jneReg['cost']);
        $this->assertEquals('REG', $jneReg['service']);
        $this->assertStringContainsString('1-2 hari kerja', $jneReg['etd']);
    }

    /**
     * Test checkout berhasil menyimpan pesanan dengan detail kurir dan ongkir RajaOngkir.
     */
    public function test_checkout_saves_order_with_rajaongkir_shipping_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Anisa Rahmawati',
            'email' => 'anisa@example.com',
            'phone' => '081234567890',
        ]);
        $product = Product::first();
        $this->assertNotNull($product);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => 1,
            ],
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'phone' => '081234567890',
            'shipping_address' => 'Jl. MH Thamrin No. 10',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Pusat',
            'city_id' => '152',
            'postal_code' => '10310',
            'courier' => 'jne',
            'courier_service' => 'REG',
            'shipping_cost' => 19000,
            'payment_method' => 'transfer_bca',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertNotNull($order);

        // Fallback tarif JNE REG ke Jakarta Pusat (city_id 152, berat 1000g) adalah Rp 18.000
        $expectedGrandTotal = (float) $product->price + 18000;
        $this->assertEquals($expectedGrandTotal, (float) $order->total_amount);

        // Pastikan detail alamat menyertakan kurir JNE - REG dan kota Jakarta Pusat
        $this->assertStringContainsString('Jakarta Pusat', $order->shipping_address);
        $this->assertStringContainsString('DKI Jakarta', $order->shipping_address);
        $this->assertStringContainsString('JNE - REG', $order->shipping_address);

        $response->assertRedirect(route('checkout.success', $order->order_number));
    }
}
