<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Tampilkan daftar seluruh ulasan pelanggan untuk dimoderasi admin.
     */
    public function index(Request $request): View
    {
        $query = Review::with(['user', 'product.category', 'order'])->latest();

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($builder) use ($keyword) {
                $builder->where('comment', 'like', "%{$keyword}%")
                    ->orWhere('admin_reply', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('product', function ($productQuery) use ($keyword) {
                        $productQuery->where('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('order', function ($orderQuery) use ($keyword) {
                        $orderQuery->where('order_number', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('rating') && $request->input('rating') !== 'all') {
            $rating = (int) $request->input('rating');
            if ($rating >= 1 && $rating <= 5) {
                $query->where('rating', $rating);
            }
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            if ($request->input('status') === 'visible') {
                $query->where('is_visible', true);
            } elseif ($request->input('status') === 'hidden') {
                $query->where('is_visible', false);
            }
        }

        if ($request->filled('reply') && $request->input('reply') !== 'all') {
            if ($request->input('reply') === 'replied') {
                $query->whereNotNull('admin_reply');
            } elseif ($request->input('reply') === 'unreplied') {
                $query->whereNull('admin_reply');
            }
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', (int) $request->input('product_id'));
        }

        $reviews = $query->paginate(10)->withQueryString();
        $products = Product::orderBy('name')->select('id', 'name', 'slug')->get();

        $stats = [
            'total' => Review::count(),
            'visible' => Review::where('is_visible', true)->count(),
            'hidden' => Review::where('is_visible', false)->count(),
            'unreplied' => Review::whereNull('admin_reply')->count(),
            'average_rating' => round((float) (Review::avg('rating') ?? 0), 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'products', 'stats'));
    }

    /**
     * Ubah status tampil atau sembunyi ulasan di halaman produk publik.
     */
    public function toggleVisibility(Review $review): RedirectResponse
    {
        $newVisibility = ! $review->is_visible;
        $review->update(['is_visible' => $newVisibility]);

        $message = $newVisibility
            ? 'Ulasan berhasil ditampilkan kembali di halaman produk.'
            : 'Ulasan berhasil disembunyikan dari halaman produk.';

        return back()->with('success', $message);
    }

    /**
     * Simpan, perbarui, atau hapus balasan resmi admin pada ulasan pelanggan.
     */
    public function reply(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['nullable', 'string', 'max:1000'],
        ], [
            'admin_reply.max' => 'Balasan admin maksimal 1000 karakter.',
        ]);

        $replyText = trim((string) ($validated['admin_reply'] ?? ''));

        if ($replyText === '') {
            $review->update([
                'admin_reply' => null,
                'replied_at' => null,
            ]);

            return back()->with('success', 'Balasan admin berhasil dihapus.');
        }

        $review->update([
            'admin_reply' => $replyText,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }

    /**
     * Hapus ulasan secara permanen.
     */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Ulasan pelanggan berhasil dihapus secara permanen.');
    }
}
