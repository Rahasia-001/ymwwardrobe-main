<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('displays dynamic variants, multi-photo thumbnails, and category-appropriate size guides on product detail', function () {
    $topsCategory = Category::create(['name' => 'Baju', 'slug' => 'baju']);
    $pantsCategory = Category::create(['name' => 'Celana', 'slug' => 'celana']);
    $dressCategory = Category::create(['name' => 'Dress', 'slug' => 'dress']);

    $topsProduct = Product::create([
        'category_id' => $topsCategory->id,
        'name' => 'Blus Linen Varian',
        'slug' => 'blus-linen-varian',
        'price' => 185000,
        'stock' => 10,
        'image' => '/storage/products/aurelia-ruffle-peplum-blouse.jpg',
        'is_active' => true,
    ]);
    ProductVariant::create([
        'product_id' => $topsProduct->id,
        'color' => 'Terracotta',
        'color_hex' => '#C26D53',
        'size' => 'M',
        'stock' => 6,
    ]);
    ProductVariant::create([
        'product_id' => $topsProduct->id,
        'color' => 'Sage Green',
        'color_hex' => '#8FA38B',
        'size' => 'L',
        'stock' => 4,
    ]);
    ProductImage::create([
        'product_id' => $topsProduct->id,
        'image_path' => '/storage/products/square-neck-ribbed-knit-sage.jpg',
        'alt_text' => 'Angle samping blus',
        'sort_order' => 1,
    ]);

    $pantsProduct = Product::create([
        'category_id' => $pantsCategory->id,
        'name' => 'Celana Kulot Linen',
        'slug' => 'celana-kulot-linen',
        'price' => 195000,
        'stock' => 5,
        'is_active' => true,
    ]);

    $dressProduct = Product::create([
        'category_id' => $dressCategory->id,
        'name' => 'Gaun Midi Linen',
        'slug' => 'gaun-midi-linen',
        'price' => 235000,
        'stock' => 5,
        'is_active' => true,
    ]);

    $topsResponse = $this->get(route('product.show', $topsProduct->slug));
    $topsResponse->assertOk();
    $topsResponse->assertSee('Terracotta');
    $topsResponse->assertSee('Sage Green');
    $topsResponse->assertSee('square-neck-ribbed-knit-sage.jpg');
    $topsResponse->assertSee('Panduan Ukuran Atasan &amp; Outerwear (cm)', false);
    $topsResponse->assertSee('Lingkar Dada');

    $pantsResponse = $this->get(route('product.show', $pantsProduct->slug));
    $pantsResponse->assertOk();
    $pantsResponse->assertSee('Panduan Ukuran Celana &amp; Bawahan (cm)', false);
    $pantsResponse->assertSee('Lingkar Pinggang');
    $pantsResponse->assertSee('Lingkar Paha');

    $dressResponse = $this->get(route('product.show', $dressProduct->slug));
    $dressResponse->assertOk();
    $dressResponse->assertSee('Panduan Ukuran Dress &amp; Terusan (cm)', false);
    $dressResponse->assertSee('Panjang Dress');
});

it('saves variant size and color to order_items, decrements variant stock, and rejects exceeding variant stock', function () {
    $user = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);

    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Kemeja Katun Varian',
        'slug' => 'kemeja-katun-varian',
        'price' => 150000,
        'stock' => 8,
        'is_active' => true,
    ]);

    $variantM = ProductVariant::create([
        'product_id' => $product->id,
        'color' => 'Onyx Black',
        'size' => 'M',
        'stock' => 2,
    ]);
    $variantL = ProductVariant::create([
        'product_id' => $product->id,
        'color' => 'Earth Beige',
        'size' => 'L',
        'stock' => 6,
    ]);

    // Ordering 3 of Onyx Black / M (stock 2) should fail even though total product stock is 8
    $failResponse = $this->actingAs($user)->post(route('checkout.store'), [
        'phone' => '081234567890',
        'shipping_address' => 'Jl. Ijen No. 1',
        'city' => 'Kota Malang',
        'city_id' => '256',
        'courier' => 'instan_malang',
        'shipping_cost' => 0,
        'payment_method' => 'transfer_bca',
        'cart_data' => json_encode([
            [
                'id' => $product->id,
                'variant_id' => $variantM->id,
                'size' => 'M',
                'color' => 'Onyx Black',
                'qty' => 3,
            ],
        ]),
    ]);

    $failResponse->assertSessionHas('error');
    expect($variantM->fresh()->stock)->toBe(2);
    expect($product->fresh()->stock)->toBe(8);

    // Ordering 2 of Onyx Black / M succeeds and stores variant metadata
    $okResponse = $this->actingAs($user)->post(route('checkout.store'), [
        'phone' => '081234567890',
        'shipping_address' => 'Jl. Ijen No. 1',
        'city' => 'Kota Malang',
        'city_id' => '256',
        'courier' => 'instan_malang',
        'shipping_cost' => 0,
        'payment_method' => 'transfer_bca',
        'cart_data' => json_encode([
            [
                'id' => $product->id,
                'variant_id' => $variantM->id,
                'size' => 'M',
                'color' => 'Onyx Black',
                'qty' => 2,
            ],
        ]),
    ]);

    $order = Order::where('user_id', $user->id)->latest('id')->first();
    expect($order)->not->toBeNull();
    $okResponse->assertRedirect(route('checkout.success', $order->order_number));

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_variant_id' => $variantM->id,
        'color' => 'Onyx Black',
        'size' => 'M',
        'quantity' => 2,
    ]);

    expect($variantM->fresh()->stock)->toBe(0);
    expect($variantL->fresh()->stock)->toBe(6);
    expect($product->fresh()->stock)->toBe(6);

    // Variant info appears in customer invoice, admin order detail, and track order
    $this->actingAs($user)
        ->get(route('checkout.success', $order->order_number))
        ->assertSee('Onyx Black')
        ->assertSee('M');

    $this->actingAs($admin)
        ->get(route('admin.orders.show', $order))
        ->assertSee('Onyx Black')
        ->assertSee('M');

    $this->get(route('track-order', ['order_number' => $order->order_number]))
        ->assertSee('Onyx Black • M');
});

it('allows admin to manage product variants and multiple gallery images', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Outerwear', 'slug' => 'outerwear']);

    $mainFile = UploadedFile::fake()->image('main.jpg', 600, 800);
    $galleryOne = UploadedFile::fake()->image('side.jpg', 600, 800);
    $galleryTwo = UploadedFile::fake()->image('back.png', 600, 800);

    $createResponse = $this->actingAs($admin)->post(route('admin.products.store'), [
        'category_id' => $category->id,
        'name' => 'Blazer Varian Baru',
        'price' => 299000,
        'stock' => 0,
        'image_file' => $mainFile,
        'is_active' => '1',
        'variants_submitted' => '1',
        'variants' => [
            ['color' => 'Warm Brown', 'color_hex' => '#8B5E3C', 'size' => 'S', 'stock' => 4],
            ['color' => 'Onyx Black', 'color_hex' => '#1C1917', 'size' => 'M', 'stock' => 6],
        ],
        'gallery_files' => [$galleryOne, $galleryTwo],
    ]);

    $createResponse->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Blazer Varian Baru')->with(['variants', 'images'])->firstOrFail();
    expect($product->stock)->toBe(10);
    expect($product->variants)->toHaveCount(2);
    expect($product->images)->toHaveCount(2);

    $firstGalleryImg = $product->images->first();

    // Update variants & remove one gallery image
    $updateResponse = $this->actingAs($admin)->put(route('admin.products.update', $product), [
        'category_id' => $category->id,
        'name' => 'Blazer Varian Baru',
        'slug' => $product->slug,
        'price' => 299000,
        'stock' => 99, // Will be overridden by variant sum
        'is_active' => '1',
        'variants_submitted' => '1',
        'variants' => [
            ['color' => 'Warm Brown', 'color_hex' => '#8B5E3C', 'size' => 'S', 'stock' => 7],
        ],
        'delete_gallery_ids' => [$firstGalleryImg->id],
    ]);

    $updateResponse->assertRedirect(route('admin.products.index'));

    $product->refresh();
    expect($product->stock)->toBe(7);
    expect($product->variants()->count())->toBe(1);
    expect($product->images()->count())->toBe(1);
});

it('generates photo-matched variants and detail gallery image from a product photo', function () {
    Storage::fake('public');

    $canvas = imagecreatetruecolor(200, 250);
    $crimson = imagecolorallocate($canvas, 190, 35, 45);
    imagefill($canvas, 0, 0, $crimson);

    ob_start();
    imagejpeg($canvas, null, 90);
    $jpegBytes = ob_get_clean();
    imagedestroy($canvas);

    Storage::disk('public')->put('products/custom-crimson-top.jpg', $jpegBytes);

    $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Kustom Foto',
        'slug' => 'custom-crimson-top',
        'price' => 210000,
        'stock' => 15,
        'image' => '/storage/products/custom-crimson-top.jpg',
        'is_active' => true,
    ]);

    $this->artisan('products:generate-variants', ['--product' => $product->slug])
        ->assertExitCode(0);

    $product->refresh();
    $variants = $product->variants()->get();
    $images = $product->images()->orderBy('sort_order')->get();

    expect($variants)->toHaveCount(8);
    expect((int) $variants->sum('stock'))->toBe(15);
    expect($variants->pluck('color')->unique()->values()->all())->toContain('Crimson Red');
    expect($variants->firstWhere('color', 'Crimson Red')->color_hex)->toMatch('/^#[0-9A-F]{6}$/i');

    expect($images)->toHaveCount(2);
    expect($images->first()->color)->toBe('Crimson Red');
    expect($images->last()->image_path)->toBe('/storage/products/custom-crimson-top-detail.jpg');
    Storage::disk('public')->assertExists('products/custom-crimson-top-detail.jpg');
});

it('renders data-color attributes on gallery thumbnails when images are mapped to colors', function () {
    $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Blus Warna Terhubung',
        'slug' => 'blus-warna-terhubung',
        'price' => 195000,
        'stock' => 10,
        'image' => '/storage/products/blus-white.jpg',
        'is_active' => true,
    ]);

    ProductVariant::create([
        'product_id' => $product->id,
        'size' => 'M',
        'color' => 'Pure White',
        'color_hex' => '#F8F8F6',
        'stock' => 6,
    ]);
    ProductVariant::create([
        'product_id' => $product->id,
        'size' => 'L',
        'color' => 'Earth Beige',
        'color_hex' => '#D6C7B2',
        'stock' => 4,
    ]);

    ProductImage::create([
        'product_id' => $product->id,
        'image_path' => '/storage/products/blus-white.jpg',
        'alt_text' => 'Blus Pure White',
        'color' => 'Pure White',
        'sort_order' => 0,
        'is_primary' => true,
    ]);
    ProductImage::create([
        'product_id' => $product->id,
        'image_path' => '/storage/products/blus-beige.jpg',
        'alt_text' => 'Blus Earth Beige',
        'color' => 'Earth Beige',
        'sort_order' => 1,
        'is_primary' => false,
    ]);

    $this->get(route('product.show', $product->slug))
        ->assertOk()
        ->assertSee('data-color="Pure White"', false)
        ->assertSee('data-color="Earth Beige"', false);
});
