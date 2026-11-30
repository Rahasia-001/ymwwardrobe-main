<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Menampilkan Halaman Detail Produk berdasarkan slug.
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'variants', 'images'])
            ->firstOrFail();

        // Ambil produk rekomendasi / terkait dari kategori yang sama
        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->with(['category', 'variants'])
            ->withReviewStats()
            ->take(4)
            ->get();

        // Jika produk kategori sejenis kurang dari 4, lengkapi dengan produk aktif lainnya
        if ($relatedProducts->count() < 4) {
            $extra = Product::where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->with(['category', 'variants'])
                ->withReviewStats()
                ->take(4 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->concat($extra);
        }

        // Muat ulasan produk yang tampil dengan relasi user
        $reviews = $product->reviews()
            ->visible()
            ->with('user')
            ->latest()
            ->get();

        $averageRating = $reviews->avg('rating') ?: 0;
        $reviewCount = $reviews->count();

        // Ambil order yang bisa di-review oleh user yang login (status completed & belum di-review)
        $reviewableOrders = collect();
        if (Auth::check()) {
            $userId = Auth::id();
            $alreadyReviewedOrderIds = Review::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->pluck('order_id');

            $reviewableOrders = Auth::user()->orders()
                ->where('status', 'completed')
                ->whereHas('items', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->whereNotIn('id', $alreadyReviewedOrderIds)
                ->get();
        }

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'reviews',
            'averageRating',
            'reviewCount',
            'reviewableOrders',
        ));
    }
}
