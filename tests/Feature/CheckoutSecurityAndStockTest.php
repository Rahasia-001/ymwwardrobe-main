<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

it('ignores tampered shipping_cost and recalculates shipping on the server', function () {
    $user = User::factory()->create();
    $product = Product::firstOrFail();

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
        'shipping_address' => 'Jl. Sudirman No. 1',
        'province' => 'DKI Jakarta',
        'city' => 'Jakarta Pusat',
        'city_id' => '152',
        'postal_code' => '10220',
        'courier' => 'jne_reg',
        'courier_service' => 'REG',
        'shipping_cost' => 0, // Tampered by client
        'payment_method' => 'transfer_bca',
        'cart_data' => $cartData,
    ]);

    $order = Order::where('user_id', $user->id)->latest('id')->first();
    expect($order)->not->toBeNull();
    // Fallback JNE REG to Jakarta Pusat (city_id 152, 1000g) is 18000
    expect((float) $order->total_amount)->toBe((float) $product->price + 18000.0);
    $response->assertRedirect(route('checkout.success', $order->order_number));
});

it('rejects instan_malang courier for destinations outside Malang Raya', function () {
    $user = User::factory()->create();
    $product = Product::firstOrFail();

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
        'shipping_address' => 'Jl. Sudirman No. 1',
        'province' => 'DKI Jakarta',
        'city' => 'Jakarta Pusat',
        'city_id' => '152',
        'courier' => 'instan_malang',
        'shipping_cost' => 0,
        'payment_method' => 'transfer_bca',
        'cart_data' => $cartData,
    ]);

    $response->assertSessionHasErrors('courier');
    expect(Order::where('user_id', $user->id)->exists())->toBeFalse();
});

it('rejects COD payment method for destinations outside Malang Raya', function () {
    $user = User::factory()->create();
    $product = Product::firstOrFail();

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
        'shipping_address' => 'Jl. Tunjungan No. 10',
        'province' => 'Jawa Timur',
        'city' => 'Kota Surabaya',
        'city_id' => '444',
        'courier' => 'jne_reg',
        'shipping_cost' => 12000,
        'payment_method' => 'cod',
        'cart_data' => $cartData,
    ]);

    $response->assertSessionHasErrors('payment_method');
    expect(Order::where('user_id', $user->id)->exists())->toBeFalse();
});

it('allows COD payment method for Malang Raya city_id', function (string $cityId) {
    $user = User::factory()->create();
    $product = Product::firstOrFail();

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
        'shipping_address' => 'Jl. Ijen No. 5',
        'province' => 'Jawa Timur',
        'city' => 'Kota Malang',
        'city_id' => $cityId,
        'courier' => 'instan_malang',
        'shipping_cost' => 0,
        'payment_method' => 'cod',
        'cart_data' => $cartData,
    ]);

    $order = Order::where('user_id', $user->id)->latest('id')->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('cod');
    $response->assertRedirect(route('checkout.success', $order->order_number));
})->with(['256', '255', '254']);

it('aggregates duplicate product_id entries in cart_data before checking stock', function () {
    $user = User::factory()->create();
    $product = Product::firstOrFail();
    $product->update(['stock' => 3]);

    $cartData = json_encode([
        [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'qty' => 2,
            'size' => 'S',
        ],
        [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'qty' => 2,
            'size' => 'M',
        ],
    ]);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'phone' => '081234567890',
        'shipping_address' => 'Jl. Veteran No. 1',
        'city' => 'Kota Malang',
        'city_id' => '256',
        'courier' => 'instan_malang',
        'shipping_cost' => 0,
        'payment_method' => 'transfer_bca',
        'cart_data' => $cartData,
    ]);

    $response->assertSessionHas('error');
    expect(Order::where('user_id', $user->id)->exists())->toBeFalse();
    expect($product->fresh()->stock)->toBe(3);
});

it('prevents admin from reactivating a cancelled order when product stock is insufficient', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $product = Product::firstOrFail();
    $product->update(['stock' => 1]);

    $order = Order::factory()->withStatus('cancelled')->create();
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 3,
        'price' => $product->price,
        'subtotal' => $product->price * 3,
    ]);

    $response = $this->actingAs($admin)
        ->patch(route('admin.orders.updateStatus', $order), [
            'status' => 'processing',
        ]);

    $response->assertSessionHas('error');
    expect($order->fresh()->status)->toBe('cancelled');
    expect($product->fresh()->stock)->toBe(1);
});

it('does not restore stock twice on duplicate Midtrans cancel notifications and re-decrements on settlement', function () {
    $product = Product::firstOrFail();
    $product->update(['stock' => 5]);

    $order = Order::factory()->withStatus('pending')->create([
        'order_number' => 'YMW-20261125-MID01',
        'payment_method' => 'midtrans',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
        'subtotal' => $product->price * 2,
    ]);

    $midtrans = app(MidtransService::class);

    // First expire -> restores 2 stock (5 -> 7)
    expect($midtrans->handleNotification([
        'order_id' => $order->order_number,
        'transaction_status' => 'expire',
    ], verifySignature: false))->toBeTrue();
    expect($product->fresh()->stock)->toBe(7);

    // Duplicate expire -> must NOT restore stock again (stays 7)
    expect($midtrans->handleNotification([
        'order_id' => $order->order_number,
        'transaction_status' => 'expire',
    ], verifySignature: false))->toBeTrue();
    expect($product->fresh()->stock)->toBe(7);

    // Late settlement after cancelled -> must re-decrement 2 stock (7 -> 5)
    expect($midtrans->handleNotification([
        'order_id' => $order->order_number,
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ], verifySignature: false))->toBeTrue();
    expect($product->fresh()->stock)->toBe(5);
    expect($order->fresh()->status)->toBe('processing');
});
