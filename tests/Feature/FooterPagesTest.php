<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('footer customer pages return successful responses', function () {
    $this->get(route('returns'))
        ->assertOk()
        ->assertSee('Return &amp; Exchange', false);

    $this->get(route('faq'))
        ->assertOk()
        ->assertSee('Frequently Asked Questions');

    $this->get(route('shipping'))
        ->assertOk()
        ->assertSee('Shipping Info');

    $this->get(route('size-guide'))
        ->assertOk()
        ->assertSee('Size Guide');

    $this->get(route('track-order'))
        ->assertOk()
        ->assertSee('Track Your Order');
});

test('footer company pages return successful responses', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Effortless Elegance');

    $this->get(route('careers'))
        ->assertOk()
        ->assertSee('Grow Your Passion');

    $this->get(route('journal'))
        ->assertOk()
        ->assertSee('The YMW Journal');
});

test('promo video and video demo showcase pages return successful responses', function () {
    $this->get(route('promo-video'))
        ->assertOk()
        ->assertSee('Showcase')
        ->assertSee('Beranda Utama');

    $this->get(route('video-demo'))
        ->assertOk()
        ->assertSee('Showcase');

    $this->get(route('demo'))
        ->assertOk()
        ->assertSee('Showcase');
});

test('track order finds an existing order and renders details', function () {
    $category = Category::create([
        'name' => 'Baju',
        'slug' => 'baju',
    ]);

    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Classic Cotton Shirt',
        'slug' => 'classic-cotton-shirt',
        'description' => 'Fine cotton shirt.',
        'price' => 199000,
        'stock' => 10,
        'material' => 'Katun',
        'color' => 'Putih',
        'is_featured' => true,
        'status' => 'published',
    ]);

    $user = User::factory()->create([
        'name' => 'Siti Rahma',
        'email' => 'siti@example.com',
        'phone' => '081234567890',
    ]);

    $order = Order::create([
        'order_number' => 'YMW-TEST-99999',
        'user_id' => $user->id,
        'shipping_address' => 'Jl. Ijen No. 10, Malang [Kurir: JNE]',
        'total_amount' => 219000,
        'status' => 'pending',
        'payment_method' => 'qris',
        'payment_status' => 'unpaid',
    ]);

    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => 199000,
        'subtotal' => 199000,
    ]);

    $this->get(route('track-order', ['order_number' => 'YMW-TEST-99999']))
        ->assertOk()
        ->assertSee('YMW-TEST-99999')
        ->assertSee('Siti Rahma')
        ->assertSee('Menunggu Pembayaran')
        ->assertSee('Classic Cotton Shirt');
});

test('track order shows not found message when invalid code is submitted', function () {
    $this->get(route('track-order', ['order_number' => 'YMW-NOTFOUND-000']))
        ->assertOk()
        ->assertSee('Pesanan Tidak Ditemukan');
});

test('footer newsletter subscription accepts valid email and redirects back with flash message', function () {
    $this->post(route('newsletter.subscribe'), [
        'email' => 'subscriber@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHas('success');
});

test('footer links in main layout point to the correct routes', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('returns'))
        ->assertSee(route('faq'))
        ->assertSee(route('shipping'))
        ->assertSee(route('track-order'))
        ->assertSee(route('about'))
        ->assertSee(route('journey'))
        ->assertSee(route('video-demo'))
        ->assertSee(route('newsletter.subscribe'))
        ->assertDontSee('<li><a href="'.route('size-guide').'"', false)
        ->assertDontSee('<li><a href="'.route('careers').'"', false)
        ->assertDontSee('<li><a href="'.route('journal').'"', false);
});
