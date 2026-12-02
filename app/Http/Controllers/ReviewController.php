<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Simpan ulasan baru untuk produk yang sudah dibeli (order completed).
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // Pastikan order milik user dan statusnya completed
        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->firstOrFail();

        // Pastikan produk ada di order tersebut
        $orderHasProduct = $order->items()
            ->where('product_id', $product->id)
            ->exists();

        if (! $orderHasProduct) {
            return back()->with('error', __('Produk ini tidak ditemukan dalam pesanan tersebut.'));
        }

        // Pastikan belum pernah review produk ini dari order yang sama
        $alreadyReviewed = Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('order_id', $order->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', __('Kamu sudah memberikan ulasan untuk produk ini dari pesanan tersebut.'));
        }

        Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', __('Ulasan berhasil dikirim! Terima kasih atas feedback kamu.'));
    }

    /**
     * Perbarui ulasan yang sudah pernah diberikan oleh pelanggan dari riwayat pesanan.
     */
    public function update(Request $request, Review $review): RedirectResponse
    {
        $user = $request->user();

        if ((int) $review->user_id !== (int) $user->id) {
            abort(403, __('Anda tidak memiliki izin untuk mengubah ulasan ini.'));
        }

        $order = $review->order;
        if (! $order || (int) $order->user_id !== (int) $user->id || $order->status !== 'completed') {
            return back()->with('error', __('Ulasan hanya dapat diubah untuk pesanan yang telah selesai.'));
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', __('Ulasan berhasil diperbarui! Terima kasih atas feedback kamu.'));
    }
}
