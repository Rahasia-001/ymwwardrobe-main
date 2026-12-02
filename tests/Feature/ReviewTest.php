<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function createReviewTestProduct(): Product
{
    $category = Category::firstOrCreate(
        ['slug' => 'pakaian-wanita'],
        ['name' => 'Pakaian Wanita']
    );

    return Product::create([
        'category_id' => $category->id,
        'name' => 'Kemeja Linen Premium',
        'slug' => 'kemeja-linen-premium-'.uniqid(),
        'description' => 'Kemeja linen berkualitas tinggi.',
        'price' => 175000,
        'original_price' => null,
        'stock' => 15,
        'tag' => 'Best Seller',
        'is_active' => true,
    ]);
}

it('displays user profile avatar on product review when user has avatar configured', function () {
    $product = createReviewTestProduct();

    $user = User::factory()->create([
        'name' => 'Adinda Putri',
        'avatar' => 'avatars/adinda.jpg',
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

    Review::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Bahan adem dan sangat nyaman dipakai!',
    ]);

    $response = $this->get(route('product.show', $product->slug));

    $response->assertStatus(200);
    $response->assertSee('Adinda Putri');
    $response->assertSee('Bahan adem dan sangat nyaman dipakai!');
    $response->assertSee($user->avatar_url);
});

it('displays initial fallback letter on product review when user does not have avatar', function () {
    $product = createReviewTestProduct();

    $user = User::factory()->create([
        'name' => 'Citra Lestari',
        'avatar' => null,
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

    Review::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Warnanya sesuai dengan di foto.',
    ]);

    $response = $this->get(route('product.show', $product->slug));

    $response->assertStatus(200);
    $response->assertSee('Citra Lestari');
    $response->assertSee('Warnanya sesuai dengan di foto.');
    $response->assertSee('C');
});

it('automatically uses profile avatar on review when user submits review without extra upload', function () {
    $product = createReviewTestProduct();

    // Pengguna yang sudah memiliki foto profil di akunnya
    $user = User::factory()->create([
        'name' => 'Yurry Mahardhika',
        'avatar' => 'avatars/yurry.jpg',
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

    // Pengguna mengirim ulasan tanpa perlu unggah foto lagi (hanya order, rating, comment)
    $response = $this->actingAs($user)
        ->post(route('review.store', $product), [
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Pengiriman cepat dan packaging sangat rapi.',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('reviews', [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Pengiriman cepat dan packaging sangat rapi.',
    ]);

    // Ulasan yang ditampilkan di halaman produk otomatis menggunakan foto profil dari akun pengguna
    $detailResponse = $this->get(route('product.show', $product->slug));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('Yurry Mahardhika');
    $detailResponse->assertSee($user->avatar_url);
    $detailResponse->assertSee('Pengiriman cepat dan packaging sangat rapi.');
});

it('prevents guests from submitting review', function () {
    $product = createReviewTestProduct();

    $response = $this->post(route('review.store', $product), [
        'order_id' => 1,
        'rating' => 5,
        'comment' => 'Review tanpa login',
    ]);

    $response->assertRedirect(route('login'));
});

it('does not render review submission form on product detail page even for users with completed orders', function () {
    $product = createReviewTestProduct();
    $user = User::factory()->create();

    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $user->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    $response = $this->actingAs($user)->get(route('product.show', $product->slug));

    $response->assertOk()
        ->assertDontSee('Tulis Ulasan')
        ->assertDontSee(route('review.store', $product), false);
});

it('disables legacy product review submission endpoint outside order history', function () {
    $product = createReviewTestProduct();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post("/product/{$product->id}/review", [
        'order_id' => 1,
        'rating' => 5,
    ]);

    $response->assertNotFound();
});

it('shows review button only before reviewing and shows edit button after reviewing in order history', function () {
    $product = createReviewTestProduct();
    $user = User::factory()->create();

    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $user->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    $beforeResponse = $this->actingAs($user)->get(route('orders.index'));
    $beforeResponse->assertOk()
        ->assertSee('Beri Ulasan')
        ->assertDontSee('Edit Ulasan')
        ->assertDontSee('Sudah Diulas');

    $this->actingAs($user)
        ->post(route('review.store', $product), [
            'order_id' => $order->id,
            'rating' => 4,
            'comment' => 'Potongan rapi dan nyaman.',
        ])
        ->assertRedirect();

    $afterResponse = $this->actingAs($user)->get(route('orders.index'));
    $afterResponse->assertOk()
        ->assertDontSee('Beri Ulasan')
        ->assertSee('Sudah Diulas')
        ->assertSee('Edit Ulasan')
        ->assertSee('Potongan rapi dan nyaman.');
});

it('prevents submitting a second review for the same product and order', function () {
    $product = createReviewTestProduct();
    $user = User::factory()->create();

    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $user->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    Review::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Ulasan pertama.',
    ]);

    $response = $this->actingAs($user)
        ->post(route('review.store', $product), [
            'order_id' => $order->id,
            'rating' => 2,
            'comment' => 'Ulasan duplikat.',
        ]);

    $response->assertRedirect()
        ->assertSessionHas('error');

    expect(Review::where('user_id', $user->id)
        ->where('product_id', $product->id)
        ->where('order_id', $order->id)
        ->count())->toBe(1);
});

it('allows the review owner to edit their review from order history and prevents other users from editing it', function () {
    $product = createReviewTestProduct();
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $order = Order::factory()->withStatus('completed')->create([
        'user_id' => $owner->id,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    $review = Review::create([
        'user_id' => $owner->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 3,
        'comment' => 'Awalnya cukup oke.',
    ]);

    // Guest cannot update
    $this->put(route('review.update', $review), [
        'rating' => 1,
        'comment' => 'Guest edit',
    ])->assertRedirect(route('login'));

    // Another user is forbidden
    $this->actingAs($otherUser)
        ->put(route('review.update', $review), [
            'rating' => 1,
            'comment' => 'Orang lain edit',
        ])
        ->assertForbidden();

    // Validation failure keeps original review intact
    $this->actingAs($owner)
        ->put(route('review.update', $review), [
            'rating' => 6,
            'comment' => 'Invalid rating',
        ])
        ->assertSessionHasErrors(['rating']);

    expect($review->fresh()->rating)->toBe(3);

    // Owner updates successfully
    $updateResponse = $this->actingAs($owner)
        ->put(route('review.update', $review), [
            'rating' => 5,
            'comment' => 'Setelah dicuci ternyata makin nyaman!',
        ]);

    $updateResponse->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('reviews', [
        'id' => $review->id,
        'rating' => 5,
        'comment' => 'Setelah dicuci ternyata makin nyaman!',
    ]);

    $this->get(route('product.show', $product->slug))
        ->assertOk()
        ->assertSee('Setelah dicuci ternyata makin nyaman!')
        ->assertDontSee('Awalnya cukup oke.');
});
