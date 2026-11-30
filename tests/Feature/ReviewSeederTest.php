<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\ReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('populates visible verified reviews for every product when running database seeder', function () {
    $this->seed();

    $products = Product::withCount([
        'reviews',
        'reviews as visible_reviews_count' => fn ($query) => $query->where('is_visible', true),
    ])->get();

    expect($products)->not->toBeEmpty();

    foreach ($products as $product) {
        expect($product->reviews_count)->toBeGreaterThanOrEqual(2);
        expect($product->visible_reviews_count)->toBe($product->reviews_count);
    }

    $reviews = Review::with(['user', 'order.items'])->get();

    expect($reviews->whereNotNull('admin_reply'))->not->toBeEmpty();
    expect($reviews->whereNull('admin_reply'))->not->toBeEmpty();

    foreach ($reviews as $review) {
        expect($review->rating)->toBeBetween(1, 5);
        expect($review->comment)->not->toBeEmpty();
        expect($review->is_visible)->toBeTrue();
        expect($review->user)->not->toBeNull();
        expect($review->order)->not->toBeNull();
        expect($review->order->user_id)->toBe($review->user_id);
        expect($review->order->status)->toBe('completed');
        expect($review->order->getRawOriginal('payment_status'))->toBe('paid');
        expect($review->order->items->pluck('product_id'))->toContain($review->product_id);
    }
});

it('preserves existing reviews while filling remaining reviews per product when run standalone', function () {
    $category = Category::create([
        'name' => 'Baju',
        'slug' => 'baju',
    ]);

    $productWithReview = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Katun Existing',
        'slug' => 'blus-katun-existing',
        'description' => 'Blus dengan ulasan awal.',
        'price' => 160000,
        'stock' => 10,
        'is_active' => true,
    ]);

    $productWithoutReview = Product::create([
        'category_id' => $category->id,
        'name' => 'Kemeja Linen Baru',
        'slug' => 'kemeja-linen-baru',
        'description' => 'Kemeja belum memiliki ulasan.',
        'price' => 185000,
        'stock' => 12,
        'is_active' => true,
    ]);

    $existingReviewer = User::factory()->create([
        'name' => 'Pengulas Awal',
        'role' => 'user',
    ]);

    $completedOrder = Order::factory()->withStatus('completed')->create([
        'user_id' => $existingReviewer->id,
    ]);
    $completedOrder->items()->create([
        'product_id' => $productWithReview->id,
        'quantity' => 1,
        'price' => $productWithReview->price,
        'subtotal' => $productWithReview->price,
    ]);

    $existingReview = Review::create([
        'user_id' => $existingReviewer->id,
        'product_id' => $productWithReview->id,
        'order_id' => $completedOrder->id,
        'rating' => 5,
        'comment' => 'Ulasan asli yang harus dipertahankan.',
    ]);

    $this->seed(ReviewSeeder::class);

    $existingReview->refresh();
    expect($existingReview->comment)->toBe('Ulasan asli yang harus dipertahankan.');
    expect($productWithReview->reviews()->count())->toBeGreaterThanOrEqual(2);
    expect($productWithoutReview->reviews()->count())->toBeGreaterThanOrEqual(2);
});

it('is idempotent when ReviewSeeder is executed multiple times', function () {
    $this->seed();

    $initialReviewCount = Review::count();
    $initialOrderCount = Order::count();

    $this->seed(ReviewSeeder::class);

    expect(Review::count())->toBe($initialReviewCount);
    expect(Order::count())->toBe($initialOrderCount);
});

it('does nothing gracefully when no products exist', function () {
    $this->seed(ReviewSeeder::class);

    expect(Review::count())->toBe(0);
    expect(Order::count())->toBe(0);
});

it('renders seeded reviews on product detail and catalog pages', function () {
    $this->seed();

    $product = Product::with(['reviews' => fn ($query) => $query->visible()->latest()])
        ->where('is_active', true)
        ->firstOrFail();

    $firstReview = $product->reviews->first();
    expect($firstReview)->not->toBeNull();

    $detailResponse = $this->get(route('product.show', $product->slug));
    $detailResponse->assertOk()
        ->assertSee($firstReview->comment)
        ->assertDontSee('Belum ada ulasan untuk produk ini');

    $shopResponse = $this->get(route('shop'));
    $shopResponse->assertOk()
        ->assertDontSee('Belum ada ulasan');
});
