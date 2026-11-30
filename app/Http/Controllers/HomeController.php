<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda YMW Wardrobe.
     */
    public function index()
    {
        $categories = Category::all();

        // Ambil 6 produk bertag "Pilihan Editor", prioritaskan produk terbaru
        $editorPicks = Product::where('is_active', true)
            ->where('tag', 'Pilihan Editor')
            ->with(['category', 'variants'])
            ->withReviewStats()
            ->latest()
            ->take(6)
            ->get();

        if ($editorPicks->count() < 6) {
            $extra = Product::where('is_active', true)
                ->whereNotIn('id', $editorPicks->pluck('id'))
                ->with(['category', 'variants'])
                ->withReviewStats()
                ->take(6 - $editorPicks->count())
                ->get();
            $editorPicks = $editorPicks->concat($extra);
        }

        return view('home', compact('categories', 'editorPicks'));
    }
}
