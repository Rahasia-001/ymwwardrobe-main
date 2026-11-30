<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('redirects guests trying to access customer orders routes to login', function () {
    $this->get(route('orders.index'))->assertRedirect(route('login'));
    $this->patch(route('orders.cancel', 'YMW-FAKE'))->assertRedirect(route('login'));
    $this->patch(route('orders.complete', 'YMW-FAKE'))->assertRedirect(route('login'));
});

it('displays only the authenticated customer orders with status filters and search', function () {
    $customer = User::factory()->create();
    $otherCustomer = User::factory()->create();
    $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Katun Anggun',
        'slug' => 'blus-katun-anggun',
        'price' => 150000,
        'stock' => 10,
        'is_active' => true,
    ]);

    $pendingOrder = Order::factory()->withStatus('pending')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-MY-PENDING-01',
        'payment_method' => 'transfer_bca',
    ]);
    $pendingOrder->items()->create([
        'product_id' => $product->id,
        'color' => 'Earth Beige',
        'size' => 'M',
        'quantity' => 1,
        'price' => 150000,
        'subtotal' => 150000,
    ]);

    $completedOrder = Order::factory()->withStatus('completed')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-MY-DONE-02',
        'payment_method' => 'qris',
    ]);
    $completedOrder->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => 150000,
        'subtotal' => 150000,
    ]);

    $otherOrder = Order::factory()->withStatus('pending')->create([
        'user_id' => $otherCustomer->id,
        'order_number' => 'YMW-OTHER-USER-99',
    ]);

    // All orders view
    $allResponse = $this->actingAs($customer)->get(route('orders.index'));
    $allResponse->assertSee('YMW-MY-PENDING-01');
    $allResponse->assertSee('YMW-MY-DONE-02');
    $allResponse->assertSee('Earth Beige');
    $allResponse->assertSee('Beri Ulasan');
    $allResponse->assertDontSee('YMW-OTHER-USER-99');

    // Filter by status=completed
    $completedResponse = $this->actingAs($customer)->get(route('orders.index', ['status' => 'completed']));
    $completedResponse->assertSee('YMW-MY-DONE-02');
    $completedResponse->assertDontSee('YMW-MY-PENDING-01');

    // Search by product name
    $searchResponse = $this->actingAs($customer)->get(route('orders.index', ['q' => 'Katun Anggun']));
    $searchResponse->assertSee('YMW-MY-PENDING-01');
    $searchResponse->assertSee('YMW-MY-DONE-02');

    // Search by order number
    $orderSearchResponse = $this->actingAs($customer)->get(route('orders.index', ['q' => 'DONE-02']));
    $orderSearchResponse->assertSee('YMW-MY-DONE-02');
    $orderSearchResponse->assertDontSee('YMW-MY-PENDING-01');
});

it('links profile recent orders to invoice detail and to the full customer orders page', function () {
    $customer = User::factory()->create();
    $order = Order::factory()->withStatus('pending')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-PROFILE-001',
        'payment_method' => 'transfer_bca',
    ]);

    $response = $this->actingAs($customer)->get(route('profile.edit'));

    $response->assertSee('YMW-PROFILE-001');
    $response->assertSee(route('checkout.success', $order->order_number), false);
    $response->assertSee(route('orders.index'), false);
});

it('allows customer to cancel their own pending order without proof and restores stock', function () {
    $customer = User::factory()->create();
    $otherCustomer = User::factory()->create();
    $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Cancel Test',
        'slug' => 'blus-cancel-test',
        'price' => 140000,
        'stock' => 4,
        'is_active' => true,
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'color' => 'Warm Brown',
        'size' => 'S',
        'stock' => 1,
    ]);

    $order = Order::factory()->withStatus('pending')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-CANCEL-SELF-01',
        'payment_method' => 'transfer_bca',
        'payment_proof' => null,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'product_variant_id' => $variant->id,
        'color' => 'Warm Brown',
        'size' => 'S',
        'quantity' => 2,
        'price' => 140000,
        'subtotal' => 280000,
    ]);

    // Other user cannot cancel
    $this->actingAs($otherCustomer)
        ->patch(route('orders.cancel', $order->order_number))
        ->assertForbidden();

    // Owner cancels successfully and stock is restored
    $response = $this->actingAs($customer)
        ->patch(route('orders.cancel', $order->order_number));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    expect($order->fresh()->status)->toBe('cancelled');
    expect($product->fresh()->stock)->toBe(6);
    expect($variant->fresh()->stock)->toBe(3);

    // Order with uploaded proof cannot be cancelled by customer
    $proofOrder = Order::factory()->withStatus('pending')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-CANCEL-PROOF-02',
        'payment_method' => 'transfer_bca',
        'payment_proof' => 'payment-proofs/sample.jpg',
    ]);

    $this->actingAs($customer)
        ->patch(route('orders.cancel', $proofOrder->order_number))
        ->assertSessionHas('error');

    expect($proofOrder->fresh()->status)->toBe('pending');
});

it('allows customer to confirm a shipped order as completed', function () {
    $customer = User::factory()->create();
    $otherCustomer = User::factory()->create();

    $shippedOrder = Order::factory()->withStatus('shipped')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-SHIPPED-01',
    ]);

    $this->actingAs($otherCustomer)
        ->patch(route('orders.complete', $shippedOrder->order_number))
        ->assertForbidden();

    $response = $this->actingAs($customer)
        ->patch(route('orders.complete', $shippedOrder->order_number));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $shippedOrder->refresh();
    expect($shippedOrder->status)->toBe('completed');
    expect($shippedOrder->getRawOriginal('payment_status'))->toBe('paid');

    // Pending order cannot be completed by customer
    $pendingOrder = Order::factory()->withStatus('pending')->create([
        'user_id' => $customer->id,
        'order_number' => 'YMW-PENDING-NO-COMPLETE',
    ]);

    $this->actingAs($customer)
        ->patch(route('orders.complete', $pendingOrder->order_number))
        ->assertSessionHas('error');

    expect($pendingOrder->fresh()->status)->toBe('pending');
});
