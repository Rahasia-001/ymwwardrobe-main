<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Halaman Katalog Lengkap (Shop) dengan Sidebar Filter dan Top Sorting Bar mirip marketplace.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $query = Product::where('is_active', true)
            ->with(['category', 'variants'])
            ->withReviewStats();

        // 1. Filter Kategori
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // 2. Pencarian Kata Kunci (dukung pencarian Bahasa Indonesia & Bahasa Inggris)
        if ($request->filled('q')) {
            $this->applyKeywordFilter($query, (string) $request->q);
        }

        // 3. Filter Rentang Harga (Batas Harga)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // 4. Filter Material / Bahan
        if ($request->filled('material')) {
            $this->applyKeywordFilter($query, (string) $request->material);
        }

        // 5. Filter Tag (Diskon/Sale, Pilihan Editor, dll)
        if ($request->filled('tag')) {
            $query->where('tag', $request->tag);
        }

        // 6. Pengurutan (Sorting)
        $currentSort = $request->get('sort', 'popular');
        switch ($currentSort) {
            case 'latest':
                $query->latest();
                break;
            case 'bestseller':
                $query->orderByRaw("CASE WHEN tag = 'Best Seller' THEN 0 ELSE 1 END")->latest();
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
            default:
                $query->orderByRaw("CASE WHEN tag = 'Pilihan Editor' THEN 0 WHEN tag = 'Best Seller' THEN 1 ELSE 2 END")->latest();
                break;
        }

        // Pagination 8 produk per halaman untuk tata letak grid rapi
        $products = $query->paginate(8)->withQueryString();

        return view('shop.index', compact('products', 'categories', 'currentSort'));
    }

    /**
     * Halaman New Arrivals dengan filter kategori cepat dan kurasi musiman.
     */
    public function newArrivals(Request $request)
    {
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('is_active', true)->where('tag', 'New Arrival');
        }])->get();

        $query = Product::where('is_active', true)
            ->where(function ($q) {
                $q->where('tag', 'New Arrival')
                    ->orWhere('created_at', '>=', now()->subDays(30));
            })
            ->with(['category', 'variants'])
            ->withReviewStats();

        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        switch ($request->get('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->get();

        return view('shop.new-arrivals', compact('products', 'categories'));
    }

    /**
     * Halaman Sales (Koleksi dengan Penawaran Diskon Spesial).
     */
    public function sales(Request $request)
    {
        $products = Product::where('is_active', true)
            ->where(function ($q) {
                $q->whereNotNull('original_price')
                    ->orWhere('tag', 'Sale');
            })
            ->with(['category', 'variants'])
            ->withReviewStats()
            ->latest()
            ->get();

        return view('shop.sales', compact('products'));
    }

    /**
     * Terapkan filter pencarian pada kolom nama/deskripsi serta terjemahan bahasa Inggris.
     */
    private function applyKeywordFilter(Builder $query, string $keyword): void
    {
        $translations = trans('products', [], 'en');
        $matchingSlugs = [];

        if (is_array($translations)) {
            foreach ($translations as $slug => $item) {
                $name = (string) ($item['name'] ?? '');
                $description = (string) ($item['description'] ?? '');

                if (stripos($name, $keyword) !== false || stripos($description, $keyword) !== false) {
                    $matchingSlugs[] = $slug;
                }
            }
        }

        $query->where(function (Builder $q) use ($keyword, $matchingSlugs) {
            $q->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");

            if (! empty($matchingSlugs)) {
                $q->orWhereIn('slug', $matchingSlugs);
            }
        });
    }
}
