<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

/*
|--------------------------------------------------------------------------
| Unified Order Status — Model Accessors
|--------------------------------------------------------------------------
*/

it('derives payment_status as unpaid for pending orders', function () {
    $order = Order::factory()->withStatus('pending')->create();

    expect($order->payment_status)->toBe('unpaid');
});

it('derives payment_status as paid for processing orders', function () {
    $order = Order::factory()->withStatus('processing')->create();

    expect($order->payment_status)->toBe('paid');
});

it('derives payment_status as paid for shipped orders', function () {
    $order = Order::factory()->withStatus('shipped')->create();

    expect($order->payment_status)->toBe('paid');
});

it('derives payment_status as paid for completed orders', function () {
    $order = Order::factory()->withStatus('completed')->create();

    expect($order->payment_status)->toBe('paid');
});

it('derives payment_status as unpaid for cancelled orders', function () {
    $order = Order::factory()->withStatus('cancelled')->create();

    expect($order->payment_status)->toBe('unpaid');
});

it('returns correct Indonesian status labels', function () {
    $mapping = [
        'pending' => 'Menunggu Pembayaran',
        'processing' => 'Sedang Dikemas',
        'shipped' => 'Dalam Pengiriman',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    foreach ($mapping as $status => $label) {
        $order = Order::factory()->withStatus($status)->create();

        expect($order->status_label)->toBe($label);
    }
});

it('returns correct badge classes per status', function () {
    $order = Order::factory()->withStatus('pending')->create();
    expect($order->status_badge_class)->toContain('amber');

    $order = Order::factory()->withStatus('processing')->create();
    expect($order->status_badge_class)->toContain('blue');

    $order = Order::factory()->withStatus('shipped')->create();
    expect($order->status_badge_class)->toContain('purple');

    $order = Order::factory()->withStatus('completed')->create();
    expect($order->status_badge_class)->toContain('emerald');

    $order = Order::factory()->withStatus('cancelled')->create();
    expect($order->status_badge_class)->toContain('rose');
});

/*
|--------------------------------------------------------------------------
| Unified Order Status — Controller: updateStatus
|--------------------------------------------------------------------------
*/

it('syncs payment_status automatically when admin updates order status', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::factory()->withStatus('pending')->create();

    $this->actingAs($admin)
        ->patch(route('admin.orders.updateStatus', $order), [
            'status' => 'processing',
        ]);

    $order->refresh();
    expect($order->status)->toBe('processing');
    expect($order->getRawOriginal('payment_status'))->toBe('paid');
});

it('rejects request without status field', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::factory()->withStatus('pending')->create();

    $this->actingAs($admin)
        ->patch(route('admin.orders.updateStatus', $order), [
            'notes' => 'some note',
        ])
        ->assertSessionHasErrors('status');
});

it('does not require payment_status in update request', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::factory()->withStatus('pending')->create();

    $this->actingAs($admin)
        ->patch(route('admin.orders.updateStatus', $order), [
            'status' => 'shipped',
        ])
        ->assertSessionHasNoErrors();

    $order->refresh();
    expect($order->getRawOriginal('payment_status'))->toBe('paid');
});

/*
|--------------------------------------------------------------------------
| Unified Order Status — Views & Dashboard
|--------------------------------------------------------------------------
*/

it('displays unified status column on admin orders index without payment status filter', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::factory()->withStatus('processing')->create();

    $response = $this->actingAs($admin)->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertSee('Sedang Dikemas');
    $response->assertSee('✓ Lunas');
    $response->assertDontSee('name="payment_status"', false);
});

it('calculates total revenue only for processing, shipped, and completed orders', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    Order::factory()->withStatus('pending')->create(['total_amount' => 100000]);
    Order::factory()->withStatus('processing')->create(['total_amount' => 250000]);
    Order::factory()->withStatus('shipped')->create(['total_amount' => 350000]);
    Order::factory()->withStatus('completed')->create(['total_amount' => 400000]);
    Order::factory()->withStatus('cancelled')->create(['total_amount' => 500000]);

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertStatus(200);
    // Total should be 250,000 + 350,000 + 400,000 = 1,000,000
    $response->assertViewHas('totalRevenue', 1000000);
});
