<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function createAdminReviewProduct(string $name = 'Blus Linen YMW', ?Category $category = null): Product
{
    $category ??= Category::firstOrCreate(
        ['slug' => 'baju-admin-review'],
        ['name' => 'Baju Admin Review']
    );

    return Product::create([
        'category_id' => $category->id,
        'name' => $name,
        'slug' => str($name)->slug()->append('-'.uniqid()),
        'description' => 'Produk untuk pengujian moderasi ulasan admin.',
        'price' => 189000,
        'original_price' => null,
        'stock' => 20,
        'tag' => 'Best Seller',
        'is_active' => true,
    ]);
}

function createCustomerReview(Product $product, int $rating = 5, ?string $comment = 'Sangat bagus.', ?User $user = null, array $overrides = []): Review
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

    return Review::create(array_merge([
        'user_id' => $reviewer->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => $rating,
        'comment' => $comment,
    ], $overrides));
}

it('redirects guests to login when accessing admin review management endpoints', function (string $method, string $routeName) {
    $product = createAdminReviewProduct();
    $review = createCustomerReview($product);
    $url = $routeName === 'admin.reviews.index'
        ? route($routeName)
        : route($routeName, $review);

    $response = $this->{$method}($url);

    $response->assertRedirect(route('login'));
})->with([
    'index' => ['get', 'admin.reviews.index'],
    'toggle visibility' => ['patch', 'admin.reviews.toggleVisibility'],
    'reply' => ['patch', 'admin.reviews.reply'],
    'destroy' => ['delete', 'admin.reviews.destroy'],
]);

it('forbids regular users from accessing admin review management endpoints', function (string $method, string $routeName) {
    $user = User::factory()->create(['role' => 'user']);
    $product = createAdminReviewProduct();
    $review = createCustomerReview($product);
    $url = $routeName === 'admin.reviews.index'
        ? route($routeName)
        : route($routeName, $review);

    $response = $this->actingAs($user)->{$method}($url);

    $response->assertForbidden();
})->with([
    'index' => ['get', 'admin.reviews.index'],
    'toggle visibility' => ['patch', 'admin.reviews.toggleVisibility'],
    'reply' => ['patch', 'admin.reviews.reply'],
    'destroy' => ['delete', 'admin.reviews.destroy'],
]);

it('allows admin to view all reviews and dashboard review summary', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $reviewer = User::factory()->create(['name' => 'Nadia Kartika']);
    $product = createAdminReviewProduct('Dress Sutra Elegan');
    createCustomerReview($product, 5, 'Potongannya sangat rapi dan nyaman.', $reviewer);

    $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
    $reviewsResponse = $this->actingAs($admin)->get(route('admin.reviews.index'));

    $dashboardResponse->assertSee('Ulasan Pelanggan Terbaru')
        ->assertSee('Kelola Semua Ulasan')
        ->assertSee('Nadia Kartika')
        ->assertSee('Dress Sutra Elegan');

    $reviewsResponse->assertSee('Manajemen Ulasan Pelanggan')
        ->assertSee('Nadia Kartika')
        ->assertSee('Dress Sutra Elegan')
        ->assertSee('Potongannya sangat rapi dan nyaman.');
});

it('filters reviews by keyword, rating, product, visibility, and reply status', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $productA = createAdminReviewProduct('Kemeja Linen Putih');
    $productB = createAdminReviewProduct('Rok Midi Krem');
    $userA = User::factory()->create(['name' => 'Sinta Dewi']);
    $userB = User::factory()->create(['name' => 'Bima Sakti']);

    createCustomerReview($productA, 5, 'Kain sangat adem.', $userA, [
        'is_visible' => true,
        'admin_reply' => 'Terima kasih atas ulasannya!',
        'replied_at' => now(),
    ]);
    createCustomerReview($productB, 2, 'Ukuran agak kecil.', $userB, [
        'is_visible' => false,
        'admin_reply' => null,
    ]);

    $byKeyword = $this->actingAs($admin)->get(route('admin.reviews.index', ['q' => 'Ukuran agak kecil']));
    $byKeyword->assertSee('Bima Sakti')->assertDontSee('Sinta Dewi');

    $byRating = $this->actingAs($admin)->get(route('admin.reviews.index', ['rating' => 5]));
    $byRating->assertSee('Sinta Dewi')->assertDontSee('Bima Sakti');

    $byHidden = $this->actingAs($admin)->get(route('admin.reviews.index', ['status' => 'hidden']));
    $byHidden->assertSee('Bima Sakti')->assertDontSee('Sinta Dewi');

    $byUnreplied = $this->actingAs($admin)->get(route('admin.reviews.index', ['reply' => 'unreplied']));
    $byUnreplied->assertSee('Bima Sakti')->assertDontSee('Sinta Dewi');

    $byProduct = $this->actingAs($admin)->get(route('admin.reviews.index', ['product_id' => $productA->id]));
    $byProduct->assertSee('Sinta Dewi')->assertDontSee('Bima Sakti');
});

it('hides and restores a review on the public product page and rating statistics', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $product = createAdminReviewProduct('Kardigan Rajut Halus');
    $visibleReview = createCustomerReview($product, 5, 'Bagus sekali!');
    $moderatedReview = createCustomerReview($product, 1, 'Ulasan spam tidak relevan.');

    $hideResponse = $this->actingAs($admin)
        ->patch(route('admin.reviews.toggleVisibility', $moderatedReview));

    $hideResponse->assertRedirect()
        ->assertSessionHas('success');
    $this->assertDatabaseHas('reviews', [
        'id' => $moderatedReview->id,
        'is_visible' => false,
    ]);

    $publicAfterHide = $this->get(route('product.show', $product->slug));
    $publicAfterHide->assertSee('Bagus sekali!')
        ->assertDontSee('Ulasan spam tidak relevan.');

    $statsAfterHide = Product::withReviewStats()->findOrFail($product->id);
    expect($statsAfterHide->average_rating)->toBe(5.0)
        ->and($statsAfterHide->review_count)->toBe(1);

    $showResponse = $this->actingAs($admin)
        ->patch(route('admin.reviews.toggleVisibility', $moderatedReview));

    $showResponse->assertRedirect()
        ->assertSessionHas('success');
    $this->assertDatabaseHas('reviews', [
        'id' => $moderatedReview->id,
        'is_visible' => true,
    ]);

    $publicAfterShow = $this->get(route('product.show', $product->slug));
    $publicAfterShow->assertSee('Ulasan spam tidak relevan.');

    $statsAfterShow = Product::withReviewStats()->findOrFail($product->id);
    expect($statsAfterShow->average_rating)->toBe(3.0)
        ->and($statsAfterShow->review_count)->toBe(2)
        ->and($visibleReview->is_visible)->toBeTrue();
});

it('allows admin to reply to a review, clear the reply, and validates reply length', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $product = createAdminReviewProduct('Jaket Denim Klasik');
    $review = createCustomerReview($product, 4, 'Bahannya tebal dan bagus.');

    $invalidResponse = $this->actingAs($admin)
        ->patch(route('admin.reviews.reply', $review), [
            'admin_reply' => str_repeat('a', 1001),
        ]);

    $invalidResponse->assertSessionHasErrors(['admin_reply']);
    $this->assertDatabaseHas('reviews', [
        'id' => $review->id,
        'admin_reply' => null,
    ]);

    $replyResponse = $this->actingAs($admin)
        ->patch(route('admin.reviews.reply', $review), [
            'admin_reply' => 'Terima kasih sudah berbelanja di YMW Wardrobe!',
        ]);

    $replyResponse->assertRedirect()
        ->assertSessionHas('success');
    $review->refresh();
    expect($review->admin_reply)->toBe('Terima kasih sudah berbelanja di YMW Wardrobe!')
        ->and($review->replied_at)->not->toBeNull();

    $publicResponse = $this->get(route('product.show', $product->slug));
    $publicResponse->assertSee('Balasan Toko')
        ->assertSee('Terima kasih sudah berbelanja di YMW Wardrobe!');

    $clearResponse = $this->actingAs($admin)
        ->patch(route('admin.reviews.reply', $review), [
            'admin_reply' => '   ',
        ]);

    $clearResponse->assertRedirect()
        ->assertSessionHas('success');
    $this->assertDatabaseHas('reviews', [
        'id' => $review->id,
        'admin_reply' => null,
        'replied_at' => null,
    ]);
});

it('allows admin to permanently delete a review', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $product = createAdminReviewProduct('Blazer Kasual Coklat');
    $review = createCustomerReview($product, 2, 'Ulasan yang harus dihapus.');

    $response = $this->actingAs($admin)
        ->delete(route('admin.reviews.destroy', $review));

    $response->assertRedirect()
        ->assertSessionHas('success');
    $this->assertModelMissing($review);

    $publicResponse = $this->get(route('product.show', $product->slug));
    $publicResponse->assertDontSee('Ulasan yang harus dihapus.');
});
