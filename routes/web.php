<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\OrderController as CustomerOrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Halaman Utama & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/new-arrivals', [ShopController::class, 'newArrivals'])->name('new-arrivals');
Route::get('/sales', [ShopController::class, 'sales'])->name('sales');
Route::get('/journey', [JourneyController::class, 'index'])->name('journey');

// Halaman Informasi & Footer
Route::get('/return-exchange', [PageController::class, 'returns'])->name('returns');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/shipping-info', [PageController::class, 'shipping'])->name('shipping');
Route::get('/size-guide', [PageController::class, 'sizeGuide'])->name('size-guide');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('track-order');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/journal', [PageController::class, 'journal'])->name('journal');
Route::get('/promo-video', [PageController::class, 'promoVideo'])->name('promo-video');
Route::get('/video-demo', [PageController::class, 'promoVideo'])->name('video-demo');
Route::get('/demo', [PageController::class, 'promoVideo'])->name('demo');
Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter.subscribe');

// Checkout & Pemesanan (Wajib Login untuk membuat pesanan)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order_number}/payment-proof', [CheckoutController::class, 'uploadPaymentProof'])->name('orders.payment-proof.store');
    Route::get('/orders/{order_number}/payment-proof', [CheckoutController::class, 'previewPaymentProof'])->name('orders.payment-proof.preview');
    Route::patch('/orders/{order_number}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order_number}/complete', [CustomerOrderController::class, 'complete'])->name('orders.complete');
});
Route::get('/orders/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/orders/{order_number}/check-status', [MidtransController::class, 'checkStatus'])->name('checkout.check-status');
Route::post('/orders/{order_number}/simulate-success', [MidtransController::class, 'simulateSuccess'])->name('checkout.simulate-success');

// Layanan Kalkulasi Ongkir (RajaOngkir API)
Route::get('/shipping/provinces', [ShippingController::class, 'provinces'])->name('shipping.provinces');
Route::get('/shipping/cities', [ShippingController::class, 'cities'])->name('shipping.cities');
Route::post('/shipping/calculate', [ShippingController::class, 'calculateCost'])->name('shipping.calculate');

// Webhook Notifikasi Midtrans
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');

// Autentikasi Pengguna
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil Pengguna & Data Pemesanan
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Ulasan Produk (hanya diakses melalui Riwayat Pesanan)
    Route::post('/orders/products/{product}/review', [ReviewController::class, 'store'])->name('review.store');
    Route::match(['put', 'patch'], '/orders/reviews/{review}', [ReviewController::class, 'update'])->name('review.update');
});

// Pengalih Bahasa (ID / EN)
Route::get('/locale/{lang}', function (string $lang) {
    $target = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
    session(['locale' => $target]);

    return redirect()->back();
})->name('locale.switch');

// Dashboard & Manajemen Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sales-chart', [DashboardController::class, 'salesChart'])->name('sales-chart');

    // Produk CRUD
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->except(['show']);

    // Kategori CRUD
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Pesanan (Orders)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/proof/preview', [OrderController::class, 'previewProof'])->name('orders.previewProof');
    Route::get('/orders/{order}/proof', [OrderController::class, 'downloadProof'])->name('orders.downloadProof');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Direktori Pengguna / Pelanggan
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/block', [UserController::class, 'block'])->name('users.block');
    Route::patch('/users/{user}/unblock', [UserController::class, 'unblock'])->name('users.unblock');

    // Moderasi & Pengelolaan Ulasan Produk
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/visibility', [AdminReviewController::class, 'toggleVisibility'])->name('reviews.toggleVisibility');
    Route::patch('/reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});
