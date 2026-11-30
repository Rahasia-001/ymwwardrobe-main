<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('redirects guests trying to upload payment proof to login', function () {
    $order = Order::factory()->withStatus('pending')->create([
        'payment_method' => 'transfer_bca',
    ]);

    $response = $this->post(route('orders.payment-proof.store', $order->order_number), [
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
    ]);

    $response->assertRedirect(route('login'));
});

it('forbids another customer from uploading or previewing payment proof', function () {
    Storage::fake(config('filesystems.default'));

    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $existingPath = UploadedFile::fake()->image('proof.png')->store('payment-proofs', config('filesystems.default'));

    $order = Order::factory()->withStatus('pending')->create([
        'user_id' => $owner->id,
        'payment_method' => 'transfer_bca',
        'payment_proof' => $existingPath,
    ]);

    $this->actingAs($otherUser)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => UploadedFile::fake()->image('hack.jpg'),
        ])
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('orders.payment-proof.preview', $order->order_number))
        ->assertForbidden();
});

it('allows order owner to upload and replace payment proof on manual transfer and QRIS orders', function (string $paymentMethod) {
    $diskName = config('filesystems.default');
    Storage::fake($diskName);

    $user = User::factory()->create();
    $order = Order::factory()->withStatus('pending')->create([
        'user_id' => $user->id,
        'payment_method' => $paymentMethod,
        'payment_proof' => null,
    ]);

    $firstFile = UploadedFile::fake()->image('bukti-1.jpg', 800, 1000);
    $firstResponse = $this->actingAs($user)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => $firstFile,
        ]);

    $firstResponse->assertRedirect(route('checkout.success', $order->order_number));
    $firstResponse->assertSessionHas('success');

    $order->refresh();
    $firstPath = $order->payment_proof;
    expect($firstPath)->not->toBeNull();
    Storage::disk($diskName)->assertExists($firstPath);

    // Replace with a WEBP file and confirm the old file is deleted
    $secondFile = UploadedFile::fake()->image('bukti-2.webp', 800, 1000);
    $this->actingAs($user)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => $secondFile,
        ])
        ->assertRedirect(route('checkout.success', $order->order_number));

    $order->refresh();
    expect($order->payment_proof)->not->toBe($firstPath);
    Storage::disk($diskName)->assertMissing($firstPath);
    Storage::disk($diskName)->assertExists($order->payment_proof);

    // Owner and admin can preview; admin can download
    $this->actingAs($user)
        ->get(route('orders.payment-proof.preview', $order->order_number))
        ->assertOk();

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('admin.orders.previewProof', $order))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.orders.downloadProof', $order))
        ->assertDownload("bukti-pesanan-{$order->order_number}.webp");
})->with(['transfer_bca', 'transfer_mandiri', 'qris']);

it('validates payment proof file type and size', function () {
    Storage::fake(config('filesystems.default'));

    $user = User::factory()->create();
    $order = Order::factory()->withStatus('pending')->create([
        'user_id' => $user->id,
        'payment_method' => 'transfer_bca',
    ]);

    $invalidFile = UploadedFile::fake()->create('document.pdf', 200, 'application/pdf');
    $this->actingAs($user)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => $invalidFile,
        ])
        ->assertSessionHasErrors('payment_proof');

    $oversizedImage = UploadedFile::fake()->image('huge.jpg')->size(3000);
    $this->actingAs($user)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => $oversizedImage,
        ])
        ->assertSessionHasErrors('payment_proof');

    expect($order->fresh()->payment_proof)->toBeNull();
});

it('rejects payment proof upload for non-manual payment methods or non-pending orders', function (string $status, string $paymentMethod) {
    Storage::fake(config('filesystems.default'));

    $user = User::factory()->create();
    $order = Order::factory()->withStatus($status)->create([
        'user_id' => $user->id,
        'payment_method' => $paymentMethod,
    ]);

    $this->actingAs($user)
        ->post(route('orders.payment-proof.store', $order->order_number), [
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ])
        ->assertSessionHas('error');

    expect($order->fresh()->payment_proof)->toBeNull();
})->with([
    'midtrans pending' => ['pending', 'midtrans'],
    'cod pending' => ['pending', 'cod'],
    'cancelled transfer' => ['cancelled', 'transfer_bca'],
    'processing transfer' => ['processing', 'transfer_mandiri'],
]);

it('auto-cancels expired pending orders older than 24 hours without proof and restores product and variant stock', function () {
    $this->freezeTime();

    $category = Category::create([
        'name' => 'Baju',
        'slug' => 'baju',
    ]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Test Auto Cancel',
        'slug' => 'blus-test-auto-cancel',
        'price' => 150000,
        'stock' => 6,
        'is_active' => true,
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'color' => 'Earth Beige',
        'size' => 'M',
        'stock' => 2,
    ]);

    $expiredOrder = Order::factory()->withStatus('pending')->create([
        'payment_method' => 'transfer_bca',
        'payment_proof' => null,
        'created_at' => now()->subHours(25),
        'updated_at' => now()->subHours(25),
    ]);
    $expiredOrder->items()->create([
        'product_id' => $product->id,
        'product_variant_id' => $variant->id,
        'color' => 'Earth Beige',
        'size' => 'M',
        'quantity' => 3,
        'price' => 150000,
        'subtotal' => 450000,
    ]);

    // Order with uploaded payment proof must NOT be auto-cancelled
    $withProofOrder = Order::factory()->withStatus('pending')->create([
        'payment_method' => 'transfer_bca',
        'payment_proof' => 'payment-proofs/uploaded.jpg',
        'created_at' => now()->subHours(30),
    ]);
    $withProofOrder->items()->create([
        'product_id' => $product->id,
        'product_variant_id' => $variant->id,
        'quantity' => 1,
        'price' => 150000,
        'subtotal' => 150000,
    ]);

    // Fresh pending order (< 24 hours) must NOT be auto-cancelled
    $recentOrder = Order::factory()->withStatus('pending')->create([
        'payment_method' => 'qris',
        'payment_proof' => null,
        'created_at' => now()->subHours(10),
    ]);

    // COD pending order (> 24 hours) must NOT be auto-cancelled
    $codOrder = Order::factory()->withStatus('pending')->create([
        'payment_method' => 'cod',
        'payment_proof' => null,
        'created_at' => now()->subHours(30),
    ]);

    $this->artisan('orders:cancel-expired')
        ->assertSuccessful();

    $expiredOrder->refresh();
    expect($expiredOrder->status)->toBe('cancelled');
    expect($expiredOrder->getRawOriginal('payment_status'))->toBe('unpaid');
    expect($expiredOrder->notes)->toContain('24 jam');

    expect($product->fresh()->stock)->toBe(9);
    expect($variant->fresh()->stock)->toBe(5);

    expect($withProofOrder->fresh()->status)->toBe('pending');
    expect($recentOrder->fresh()->status)->toBe('pending');
    expect($codOrder->fresh()->status)->toBe('pending');
});
