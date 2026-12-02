<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::where('role', 'user')->first();
        $this->actingAs($user);

        $response = $this->get('/admin');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_see_metrics(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan Toko');
        $response->assertSee('Total Pendapatan');
        $response->assertSee('Katalog Produk');
    }

    public function test_admin_can_view_product_list_and_create_product(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $category = Category::first();

        // 1. Visit index and create form
        $response = $this->get('/admin/products');
        $response->assertStatus(200);

        $createResponse = $this->get('/admin/products/create');
        $createResponse->assertStatus(200);

        // 2. Store new product
        $storeResponse = $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Kemeja Linen Sage Green',
            'slug' => 'kemeja-linen-sage-green',
            'description' => 'Kemeja linen adem dengan potongan santai.',
            'price' => 245000,
            'original_price' => 295000,
            'stock' => 12,
            'tag' => 'New Arrival',
            'is_active' => '1',
        ]);

        $storeResponse->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Kemeja Linen Sage Green',
            'slug' => 'kemeja-linen-sage-green',
            'stock' => 12,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_edit_and_update_product(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $product = Product::first();

        $editResponse = $this->get("/admin/products/{$product->id}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertSee($product->name);

        $updateResponse = $this->put("/admin/products/{$product->id}", [
            'category_id' => $product->category_id,
            'name' => $product->name.' (Updated)',
            'slug' => $product->slug.'-updated',
            'description' => 'Deskripsi baru yang diperbarui.',
            'price' => 350000,
            'stock' => 50,
            'tag' => 'Best Seller',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name.' (Updated)',
            'price' => 350000,
            'stock' => 50,
        ]);
    }

    public function test_admin_can_delete_product(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $product = Product::first();

        $deleteResponse = $this->delete("/admin/products/{$product->id}");
        $deleteResponse->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_admin_can_create_product_with_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $category = Category::first();
        $file = UploadedFile::fake()->image('dress.jpg', 600, 800);

        $response = $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Dress Pesta Lavender',
            'price' => 450000,
            'stock' => 5,
            'image_file' => $file,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Dress Pesta Lavender')->first();
        $this->assertNotNull($product);
        $this->assertStringStartsWith('/storage/products/', $product->image);

        $storagePath = Str::after($product->image, '/storage/');
        Storage::disk('public')->assertExists($storagePath);
    }

    public function test_admin_can_update_product_with_new_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $category = Category::first();
        $oldFile = UploadedFile::fake()->image('old-dress.jpg', 600, 800);

        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Dress Sage',
            'price' => 300000,
            'stock' => 10,
            'image_file' => $oldFile,
            'is_active' => '1',
        ]);

        $product = Product::where('name', 'Dress Sage')->first();
        $oldStoragePath = Str::after($product->image, '/storage/');
        Storage::disk('public')->assertExists($oldStoragePath);

        // Update with new image
        $newFile = UploadedFile::fake()->image('new-dress.png', 600, 800);
        $updateResponse = $this->put("/admin/products/{$product->id}", [
            'category_id' => $product->category_id,
            'name' => 'Dress Sage Updated',
            'slug' => $product->slug,
            'price' => 320000,
            'stock' => 8,
            'image_file' => $newFile,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $newStoragePath = Str::after($product->image, '/storage/');

        $this->assertNotEquals($oldStoragePath, $newStoragePath);
        Storage::disk('public')->assertMissing($oldStoragePath);
        Storage::disk('public')->assertExists($newStoragePath);
    }

    public function test_admin_can_remove_product_image_on_update(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $category = Category::first();
        $file = UploadedFile::fake()->image('tote.jpg');

        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Tote Bag Canvas',
            'price' => 120000,
            'stock' => 15,
            'image_file' => $file,
            'is_active' => '1',
        ]);

        $product = Product::where('name', 'Tote Bag Canvas')->first();
        $storagePath = Str::after($product->image, '/storage/');
        Storage::disk('public')->assertExists($storagePath);

        // Remove image
        $response = $this->put("/admin/products/{$product->id}", [
            'category_id' => $product->category_id,
            'name' => 'Tote Bag Canvas',
            'slug' => $product->slug,
            'price' => 120000,
            'stock' => 15,
            'remove_image' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product->refresh();

        $this->assertNull($product->image);
        Storage::disk('public')->assertMissing($storagePath);
    }

    public function test_admin_can_view_orders_and_update_order_status(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $product = Product::first();

        $customer = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
        ]);

        // Buat order percobaan
        $order = Order::create([
            'order_number' => 'YMW-TEST-12345',
            'user_id' => $customer->id,
            'shipping_address' => 'Jl. Ijen No. 10, Malang [Kurir: JNE]',
            'total_amount' => 319000,
            'status' => 'pending',
            'payment_method' => 'transfer_bank',
            'payment_status' => 'unpaid',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 319000,
            'subtotal' => 319000,
        ]);

        // 1. Check order index
        $indexResponse = $this->get('/admin/orders');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('YMW-TEST-12345');

        // 2. Check order show
        $showResponse = $this->get("/admin/orders/{$order->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Budi Santoso');
        $showResponse->assertSee('YMW-TEST-12345');

        // 3. Update order status
        $updateResponse = $this->patch("/admin/orders/{$order->id}/status", [
            'status' => 'processing',
            'payment_status' => 'paid',
            'notes' => 'Pembayaran BCA terverifikasi.',
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
            'payment_status' => 'paid',
            'notes' => 'Pembayaran BCA terverifikasi.',
        ]);
    }

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // 1. Visit index and search
        $indexResponse = $this->get('/admin/categories?q=Baju');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Kategori Busana');
        $indexResponse->assertSee('Baju');

        // 2. Visit create form
        $createResponse = $this->get('/admin/categories/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tambah Kategori Baru');

        // 3. Store new category
        $storeResponse = $this->post('/admin/categories', [
            'name' => 'Outerwear Premium',
            'slug' => 'outerwear-premium',
            'description' => 'Koleksi jaket, mantel, dan luaran.',
            'image' => 'https://example.com/outerwear.jpg',
        ]);

        $storeResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'Outerwear Premium',
            'slug' => 'outerwear-premium',
        ]);

        $createdCategory = Category::where('slug', 'outerwear-premium')->first();

        // 4. Visit edit form
        $editResponse = $this->get("/admin/categories/{$createdCategory->id}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Ubah Data Kategori');
        $editResponse->assertSee('Outerwear Premium');

        // 5. Update category
        $updateResponse = $this->put("/admin/categories/{$createdCategory->id}", [
            'name' => 'Outerwear & Coat',
            'slug' => 'outerwear-coat',
            'description' => 'Koleksi jaket dan mantel musim dingin.',
        ]);

        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $createdCategory->id,
            'name' => 'Outerwear & Coat',
            'slug' => 'outerwear-coat',
        ]);

        // 6. Delete category without products succeeds
        $deleteResponse = $this->delete("/admin/categories/{$createdCategory->id}");
        $deleteResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', [
            'id' => $createdCategory->id,
        ]);
    }

    public function test_admin_can_create_category_with_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('category-cover.jpg', 600, 800);

        $response = $this->post('/admin/categories', [
            'name' => 'Aksesoris Cantik',
            'slug' => 'aksesoris-cantik',
            'description' => 'Aneka aksesoris pelengkap busana.',
            'image_file' => $file,
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'aksesoris-cantik')->first();
        $this->assertNotNull($category);
        $this->assertStringStartsWith('/storage/categories/', $category->image);

        $storagePath = Str::after($category->image, '/storage/');
        Storage::disk('public')->assertExists($storagePath);
    }

    public function test_admin_can_update_category_with_new_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $oldFile = UploadedFile::fake()->image('old-cat.jpg', 600, 800);

        $this->post('/admin/categories', [
            'name' => 'Sepatu & Sandal',
            'slug' => 'sepatu-sandal',
            'image_file' => $oldFile,
        ]);

        $category = Category::where('slug', 'sepatu-sandal')->first();
        $oldStoragePath = Str::after($category->image, '/storage/');
        Storage::disk('public')->assertExists($oldStoragePath);

        // Update with new image
        $newFile = UploadedFile::fake()->image('new-cat.png', 600, 800);
        $updateResponse = $this->put("/admin/categories/{$category->id}", [
            'name' => 'Sepatu & Sandal Elegan',
            'slug' => $category->slug,
            'image_file' => $newFile,
        ]);

        $updateResponse->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $newStoragePath = Str::after($category->image, '/storage/');

        $this->assertNotEquals($oldStoragePath, $newStoragePath);
        Storage::disk('public')->assertMissing($oldStoragePath);
        Storage::disk('public')->assertExists($newStoragePath);
    }

    public function test_admin_can_remove_category_image_on_update(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('cat-cover.jpg');

        $this->post('/admin/categories', [
            'name' => 'Mukena & Sarung',
            'slug' => 'mukena-sarung',
            'image_file' => $file,
        ]);

        $category = Category::where('slug', 'mukena-sarung')->first();
        $storagePath = Str::after($category->image, '/storage/');
        Storage::disk('public')->assertExists($storagePath);

        // Remove image
        $response = $this->put("/admin/categories/{$category->id}", [
            'name' => 'Mukena & Sarung',
            'slug' => $category->slug,
            'remove_image' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $category->refresh();

        $this->assertNull($category->image);
        Storage::disk('public')->assertMissing($storagePath);
    }

    public function test_category_cannot_be_deleted_if_has_products(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Find category with products (e.g. Baju, Tas, Celana, Hijab)
        $categoryWithProducts = Category::whereHas('products')->first();
        $this->assertNotNull($categoryWithProducts);

        $deleteResponse = $this->delete("/admin/categories/{$categoryWithProducts->id}");
        $deleteResponse->assertRedirect(route('admin.categories.index'));
        $deleteResponse->assertSessionHas('error');

        // Verify category is still in database
        $this->assertDatabaseHas('categories', [
            'id' => $categoryWithProducts->id,
        ]);
    }

    public function test_category_name_must_be_unique(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $existing = Category::first();

        $response = $this->post('/admin/categories', [
            'name' => $existing->name,
            'slug' => 'unique-slug-here',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_admin_can_fetch_sales_chart_data(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Test Daily
        $dailyResponse = $this->getJson('/admin/sales-chart?period=daily');
        $dailyResponse->assertStatus(200);
        $dailyResponse->assertJsonStructure([
            'period',
            'period_title',
            'labels',
            'data',
            'orders_count',
            'total_revenue',
            'total_revenue_formatted',
            'total_orders',
            'has_data',
        ]);
        $this->assertSame('daily', $dailyResponse->json('period'));
        $this->assertSame('30 Hari Terakhir', $dailyResponse->json('period_title'));
        $this->assertCount(30, $dailyResponse->json('labels'));
        $this->assertCount(30, $dailyResponse->json('data'));

        // Test Custom Date Range
        $customResponse = $this->getJson('/admin/sales-chart?period=daily&start_date=2026-10-01&end_date=2026-10-07');
        $customResponse->assertStatus(200);
        $this->assertSame('daily', $customResponse->json('period'));
        $this->assertCount(7, $customResponse->json('labels'));

        // Test Weekly
        $weeklyResponse = $this->getJson('/admin/sales-chart?period=weekly');
        $weeklyResponse->assertStatus(200);
        $this->assertSame('weekly', $weeklyResponse->json('period'));
        $this->assertCount(12, $weeklyResponse->json('labels'));

        // Test Monthly
        $monthlyResponse = $this->getJson('/admin/sales-chart?period=monthly');
        $monthlyResponse->assertStatus(200);
        $this->assertSame('monthly', $monthlyResponse->json('period'));
        $this->assertCount(12, $monthlyResponse->json('labels'));

        // Test Yearly
        $yearlyResponse = $this->getJson('/admin/sales-chart?period=yearly');
        $yearlyResponse->assertStatus(200);
        $this->assertSame('yearly', $yearlyResponse->json('period'));
        $this->assertCount(5, $yearlyResponse->json('labels'));
    }

    public function test_admin_dashboard_displays_user_profile_avatars_for_admin_and_recent_order_customers(): void
    {
        $admin = User::where('role', 'admin')->first();
        $admin->update(['avatar' => 'avatars/admin-avatar.jpg']);

        $customer = User::factory()->create([
            'name' => 'Pelanggan Avatar Dashboard',
            'avatar' => 'avatars/customer-dashboard.jpg',
        ]);

        Order::factory()->withStatus('processing')->create([
            'user_id' => $customer->id,
            'order_number' => 'YMW-AVATAR-DASH-01',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee($admin->avatar_url)
            ->assertSee($customer->avatar_url)
            ->assertSee('Pelanggan Avatar Dashboard');
    }
}
