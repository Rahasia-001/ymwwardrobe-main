<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function createTestProduct(array $overrides = []): Product
{
    $category = $overrides['category'] ?? Category::firstOrCreate(
        ['slug' => 'baju'],
        ['name' => 'Baju']
    );
    unset($overrides['category']);

    $slug = $overrides['slug'] ?? 'test-product-'.uniqid();

    return Product::create(array_merge([
        'category_id' => $category->id,
        'name' => 'Blus Katun Pilihan',
        'slug' => $slug,
        'description' => 'Deskripsi produk uji.',
        'price' => 150000,
        'original_price' => null,
        'stock' => 10,
        'tag' => 'Pilihan Editor',
        'is_active' => true,
    ], $overrides));
}

function createReviewForProduct(Product $product, int $rating, ?User $user = null): Review
{
    $reviewer = $user ?? User::factory()->create();
    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $reviewer->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    return Review::create([
        'user_id' => $reviewer->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => $rating,
        'comment' => 'Kualitas bagus.',
    ]);
}

it('displays dynamic user review stars and counts on product cards across catalog pages', function (string $routeName, array $productAttributes) {
    $product = createTestProduct($productAttributes);
    createReviewForProduct($product, 5);
    createReviewForProduct($product, 4);

    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertSee($product->name)
        ->assertSee('Rating 4.5 dari 5 (2 ulasan)')
        ->assertSee('4.5')
        ->assertSee('(2)')
        ->assertDontSee('★ 4.9');
})->with([
    'home' => ['home', ['name' => 'Blus Editor Bintang', 'tag' => 'Pilihan Editor']],
    'shop' => ['shop', ['name' => 'Blus Katalog Bintang', 'tag' => 'Best Seller']],
    'new arrivals' => ['new-arrivals', ['name' => 'Blus Rilisan Baru', 'tag' => 'New Arrival']],
    'sales' => ['sales', ['name' => 'Blus Promo Diskon', 'tag' => 'Sale', 'original_price' => 200000]],
]);

it('displays zero review state on product cards when no user reviews exist', function () {
    $product = createTestProduct([
        'name' => 'Produk Tanpa Ulasan',
        'tag' => 'Best Seller',
    ]);

    $response = $this->get(route('shop'));

    $response->assertOk()
        ->assertSee($product->name)
        ->assertSee('Belum ada ulasan')
        ->assertSee('0.0 (0)')
        ->assertDontSee('★ 4.9');
});

it('updates product card stars after a user submits a product review', function () {
    $user = User::factory()->create();
    $product = createTestProduct([
        'name' => 'Jaket Ulasan Baru',
        'tag' => 'Pilihan Editor',
    ]);
    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $user->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    $this->actingAs($user)
        ->post(route('review.store', $product), [
            'order_id' => $order->id,
            'rating' => 3,
            'comment' => 'Bahannya adem.',
        ])
        ->assertRedirect();

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Rating 3.0 dari 5 (1 ulasan)')
        ->assertSee('3.0')
        ->assertSee('(1)');
});

it('displays user review stars on related product cards on the product detail page', function () {
    $category = Category::create(['name' => 'Dress', 'slug' => 'dress']);
    $mainProduct = createTestProduct([
        'category' => $category,
        'name' => 'Gaun Utama',
        'slug' => 'gaun-utama',
    ]);
    $relatedProduct = createTestProduct([
        'category' => $category,
        'name' => 'Gaun Rekomendasi',
        'slug' => 'gaun-rekomendasi',
    ]);
    createReviewForProduct($relatedProduct, 4);

    $response = $this->get(route('product.show', $mainProduct->slug));

    $response->assertOk()
        ->assertSee('Gaun Rekomendasi')
        ->assertSee('Rating 4.0 dari 5 (1 ulasan)')
        ->assertDontSee('★ 4.9');
});

it('renders a direct brown icon cart button without hover popup overlay on product cards', function (string $routeName, array $productAttributes) {
    $product = createTestProduct($productAttributes);

    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertSee('bg-[#8B5E3C] hover:bg-[#7A5235]', false)
        ->assertSee('Tambah '.$product->name.' ke Keranjang')
        ->assertSee('YMW.addToCart(', false)
        ->assertDontSee('translate-y-full')
        ->assertDontSee('+ Keranjang');
})->with([
    'home' => ['home', ['name' => 'Blus Tombol Home', 'tag' => 'Pilihan Editor']],
    'shop' => ['shop', ['name' => 'Blus Tombol Shop', 'tag' => 'Best Seller']],
    'new arrivals' => ['new-arrivals', ['name' => 'Blus Tombol New', 'tag' => 'New Arrival']],
    'sales' => ['sales', ['name' => 'Blus Tombol Sale', 'tag' => 'Sale', 'original_price' => 190000]],
]);

it('eager loads product review statistics without extra per-product queries', function () {
    $first = createTestProduct(['name' => 'Produk Satu']);
    $second = createTestProduct(['name' => 'Produk Dua']);
    createReviewForProduct($first, 5);
    createReviewForProduct($first, 4);

    $products = Product::whereIn('id', [$first->id, $second->id])
        ->withReviewStats()
        ->orderBy('id')
        ->get();

    DB::enableQueryLog();
    DB::flushQueryLog();

    $stats = $products->map(fn (Product $item) => [
        'avg' => $item->average_rating,
        'count' => $item->review_count,
    ])->all();

    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    expect($queries)->toBeEmpty()
        ->and($stats)->toBe([
            ['avg' => 4.5, 'count' => 2],
            ['avg' => 0.0, 'count' => 0],
        ]);
});

it('localizes product card rating and cart button labels in english', function () {
    $product = createTestProduct(['name' => 'Blus Lokal Inggris']);
    createReviewForProduct($product, 4);

    $response = $this->withSession(['locale' => 'en'])->get(route('shop'));

    $response->assertOk()
        ->assertSee('Rated 4.0 out of 5 (1 reviews)')
        ->assertSee('Add '.$product->name.' to Cart');
});

it('renders wishlist indicator attributes and active color classes on product cards and product detail page', function () {
    $product = createTestProduct(['name' => 'Blus Wishlist Indikator']);

    $shopResponse = $this->get(route('shop'));
    $shopResponse->assertOk()
        ->assertSee('data-wishlist-btn', false)
        ->assertSee('data-product-id="'.$product->id.'"', false)
        ->assertSee('bg-red-600 hover:bg-red-700 text-white opacity-100', false)
        ->assertSee('Hapus '.$product->name.' dari Wishlist');

    $detailResponse = $this->get(route('product.show', $product->slug));
    $detailResponse->assertOk()
        ->assertSee('data-wishlist-btn', false)
        ->assertSee('data-product-id="'.$product->id.'"', false)
        ->assertSee('bg-red-50 hover:bg-red-100 text-red-600', false)
        ->assertSee('Hapus dari Wishlist');
});

it('does not auto-open cart or wishlist drawer when adding a product and renders toast notification container', function () {
    $product = createTestProduct(['name' => 'Blus Notifikasi Non Popup']);

    $shopResponse = $this->get(route('shop'));
    $shopResponse->assertOk()
        ->assertSee('id="ymw-toast-container"', false)
        ->assertSee('data-cart-btn', false)
        ->assertSee('YMW.addToCart(', false)
        ->assertSee('YMW.toggleWishlist(', false)
        ->assertDontSee('), true)', false);

    $detailResponse = $this->get(route('product.show', $product->slug));
    $detailResponse->assertOk()
        ->assertSee('id="ymw-toast-container"', false)
        ->assertSee('data-cart-btn', false)
        ->assertSee('window.YMW.addToCart(payload, false, payload.qty)', false)
        ->assertSee('window.YMW.toggleWishlist(payload, false)', false)
        ->assertDontSee("window.YMW.openDrawer('cart')", false);
});
