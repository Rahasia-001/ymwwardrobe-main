<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected string $serverKey = 'SB-Mid-server-TESTKEY123';

    protected string $clientKey = 'SB-Mid-client-TESTKEY123';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        Config::set('services.midtrans.server_key', $this->serverKey);
        Config::set('services.midtrans.client_key', $this->clientKey);
        Config::set('services.midtrans.is_production', false);
    }

    /**
     * Test checkout berhasil memilih Midtrans dan membuat snap token.
     */
    public function test_checkout_with_midtrans_generates_snap_token_and_redirects(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'mock-snap-token-abc12345',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/mock-snap-token-abc12345',
            ], 201),
        ]);

        $user = User::factory()->create([
            'name' => 'Maya Permata',
            'email' => 'maya@example.com',
            'phone' => '08123456789',
        ]);
        $product = Product::first();

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => 1,
            ],
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Soekarno Hatta No. 88',
            'city' => 'Kota Malang',
            'postal_code' => '65141',
            'courier' => 'instan_malang',
            'shipping_cost' => 0,
            'payment_method' => 'midtrans',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals('midtrans', $order->payment_method);
        $this->assertEquals('mock-snap-token-abc12345', $order->snap_token);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('unpaid', $order->payment_status);

        $response->assertRedirect(route('checkout.success', $order->order_number));

        // Periksa halaman invoice menampilkan Midtrans Snap info
        $successResponse = $this->get(route('checkout.success', $order->order_number));
        $successResponse->assertStatus(200);
        $successResponse->assertSee('Midtrans Payment Gateway');
        $successResponse->assertSee('Bayar Sekarang via Midtrans');
        $successResponse->assertSee('mock-snap-token-abc12345');
    }

    /**
     * Test webhook notifikasi Midtrans berhasil memproses status settlement menjadi paid.
     */
    public function test_midtrans_webhook_handles_settlement_notification(): void
    {
        $order = Order::factory()->withStatus('pending')->create([
            'order_number' => 'YMW-20261116-TEST1',
            'total_amount' => 150000,
            'payment_method' => 'midtrans',
        ]);

        $orderId = $order->order_number;
        $statusCode = '200';
        $grossAmount = '150000.00';
        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        $payload = [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'transaction_id' => 'tx-midtrans-999999',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $order->refresh();
        $this->assertEquals('processing', $order->status);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('qris', $order->midtrans_payment_type);
        $this->assertEquals('tx-midtrans-999999', $order->midtrans_transaction_id);
    }

    /**
     * Test webhook notifikasi Midtrans menolak jika signature tidak valid.
     */
    public function test_midtrans_webhook_rejects_invalid_signature(): void
    {
        $order = Order::factory()->withStatus('pending')->create([
            'order_number' => 'YMW-20261116-TEST2',
            'total_amount' => 150000,
            'payment_method' => 'midtrans',
        ]);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => 'invalid-signature-hash-value',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertStatus(400);

        $order->refresh();
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('unpaid', $order->payment_status);
    }

    /**
     * Test webhook notifikasi Midtrans membatalkan pesanan saat status cancel atau expire.
     */
    public function test_midtrans_webhook_handles_expire_or_cancel(): void
    {
        $order = Order::factory()->withStatus('pending')->create([
            'order_number' => 'YMW-20261116-TEST3',
            'total_amount' => 100000,
            'payment_method' => 'midtrans',
        ]);

        $orderId = $order->order_number;
        $statusCode = '200';
        $grossAmount = '100000.00';
        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        $payload = [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'expire',
            'fraud_status' => 'accept',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertStatus(200);

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals('unpaid', $order->payment_status);
    }

    /**
     * Test route cek status sinkron dengan API Midtrans.
     */
    public function test_check_status_syncs_with_midtrans_api(): void
    {
        $order = Order::factory()->withStatus('pending')->create([
            'order_number' => 'YMW-20261116-TEST4',
            'total_amount' => 200000,
            'payment_method' => 'midtrans',
        ]);

        $orderId = $order->order_number;
        $statusCode = '200';
        $grossAmount = '200000.00';
        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        Http::fake([
            "https://api.sandbox.midtrans.com/v2/{$orderId}/status" => Http::response([
                'order_id' => $orderId,
                'status_code' => $statusCode,
                'gross_amount' => $grossAmount,
                'signature_key' => $signature,
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'bank_transfer',
                'transaction_id' => 'tx-midtrans-sync-444',
            ], 200),
        ]);

        $response = $this->get(route('checkout.check-status', $order->order_number));

        $response->assertRedirect(route('checkout.success', $order->order_number));

        $order->refresh();
        $this->assertEquals('processing', $order->status);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('bank_transfer', $order->midtrans_payment_type);
    }

    /**
     * Test simulasi pembayaran sukses mode demo berhasil menandai pesanan lunas.
     */
    public function test_simulate_success_marks_order_as_paid(): void
    {
        $order = Order::factory()->withStatus('pending')->create([
            'order_number' => 'YMW-20261116-TEST5',
            'total_amount' => 165000,
            'payment_method' => 'midtrans',
        ]);

        $response = $this->post(route('checkout.simulate-success', $order->order_number));

        $response->assertRedirect(route('checkout.success', $order->order_number));
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('processing', $order->status);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('sandbox_simulation', $order->midtrans_payment_type);
        $this->assertNotNull($order->midtrans_transaction_id);
    }
}
