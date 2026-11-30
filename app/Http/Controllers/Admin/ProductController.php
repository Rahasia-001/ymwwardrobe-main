<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Tampilkan Daftar Produk.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $query = Product::with(['category', 'variants'])->latest();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('tag')) {
            $query->where('tag', $request->tag);
        }

        $products = $query->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Tampilkan Formulir Tambah Produk.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $availableTags = ['Pilihan Editor', 'New Arrival', 'Best Seller', 'Sale'];

        return view('admin.products.create', compact('categories', 'availableTags'));
    }

    /**
     * Simpan Produk Baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'tag' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'variants' => 'nullable|array',
            'variants.*.color' => 'nullable|string|max:100',
            'variants.*.color_hex' => 'nullable|string|max:20',
            'variants.*.size' => 'nullable|string|max:50',
            'variants.*.stock' => 'nullable|integer|min:0',
            'variants.*.sku' => 'nullable|string|max:100',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gallery_urls' => 'nullable|array',
            'gallery_urls.*' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $validated['image'] = '/storage/'.$path;
        }

        unset($validated['image_file'], $validated['variants'], $validated['gallery_files'], $validated['gallery_urls']);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $count = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$count++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_active'] = $request->has('is_active');

        DB::transaction(function () use ($request, $validated): void {
            $product = Product::create($validated);
            $this->syncVariants($request, $product);
            $this->syncGalleryImages($request, $product);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan ke katalog!');
    }

    /**
     * Tampilkan Formulir Edit Produk.
     */
    public function edit(Product $product)
    {
        $product->load(['variants', 'images']);
        $categories = Category::orderBy('name')->get();
        $availableTags = ['Pilihan Editor', 'New Arrival', 'Best Seller', 'Sale'];

        return view('admin.products.edit', compact('product', 'categories', 'availableTags'));
    }

    /**
     * Perbarui Data Produk.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,'.$product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_image' => 'nullable|boolean',
            'tag' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'variants' => 'nullable|array',
            'variants.*.id' => 'nullable|integer',
            'variants.*.color' => 'nullable|string|max:100',
            'variants.*.color_hex' => 'nullable|string|max:20',
            'variants.*.size' => 'nullable|string|max:50',
            'variants.*.stock' => 'nullable|integer|min:0',
            'variants.*.sku' => 'nullable|string|max:100',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gallery_urls' => 'nullable|array',
            'gallery_urls.*' => 'nullable|string|max:1000',
            'delete_gallery_ids' => 'nullable|array',
            'delete_gallery_ids.*' => 'integer',
        ]);

        if ($request->boolean('remove_image')) {
            $this->deleteLocalProductFile($product->getRawOriginal('image'));
            $validated['image'] = null;
        } elseif ($request->hasFile('image_file')) {
            $this->deleteLocalProductFile($product->getRawOriginal('image'));
            $path = $request->file('image_file')->store('products', 'public');
            $validated['image'] = '/storage/'.$path;
        } elseif ($request->filled('image')) {
            if ($product->getRawOriginal('image') && $product->getRawOriginal('image') !== $validated['image']) {
                $this->deleteLocalProductFile($product->getRawOriginal('image'));
            }
            $validated['image'] = $request->input('image');
        } else {
            $validated['image'] = $product->getRawOriginal('image');
        }

        unset(
            $validated['image_file'],
            $validated['remove_image'],
            $validated['variants'],
            $validated['gallery_files'],
            $validated['gallery_urls'],
            $validated['delete_gallery_ids']
        );

        $validated['is_active'] = $request->has('is_active');

        DB::transaction(function () use ($request, $product, $validated): void {
            $product->update($validated);
            $this->syncVariants($request, $product);
            $this->syncGalleryImages($request, $product);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Hapus Produk.
     */
    public function destroy(Product $product)
    {
        $product->load('images');
        $this->deleteLocalProductFile($product->getRawOriginal('image'));
        foreach ($product->images as $img) {
            $this->deleteLocalProductFile($img->getRawOriginal('image_path'));
        }

        $productName = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk '{$productName}' berhasil dihapus.");
    }

    /**
     * Sinkronkan daftar varian warna & ukuran milik produk jika dikirim dari form admin.
     */
    private function syncVariants(Request $request, Product $product): void
    {
        if (! $request->has('variants_submitted') && ! $request->has('variants')) {
            return;
        }

        $rawVariants = $request->input('variants', []);
        $normalized = [];

        foreach ((array) $rawVariants as $row) {
            if (! is_array($row)) {
                continue;
            }
            $color = trim((string) ($row['color'] ?? ''));
            $size = trim((string) ($row['size'] ?? ''));
            if ($color === '' || $size === '') {
                continue;
            }

            $key = strtolower($color).'|'.strtolower($size);
            $normalized[$key] = [
                'color' => $color,
                'color_hex' => ProductVariant::resolveColorHex($color, $row['color_hex'] ?? null),
                'size' => $size,
                'stock' => max(0, (int) ($row['stock'] ?? 0)),
                'sku' => ($sku = trim((string) ($row['sku'] ?? ''))) !== '' ? $sku : null,
            ];
        }

        $existingVariants = $product->variants()->get();
        $keptIds = [];

        foreach ($normalized as $variantData) {
            $saved = ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'color' => $variantData['color'],
                    'size' => $variantData['size'],
                ],
                [
                    'color_hex' => $variantData['color_hex'],
                    'stock' => $variantData['stock'],
                    'sku' => $variantData['sku'],
                ]
            );
            $keptIds[] = $saved->id;
        }

        $staleIds = $existingVariants->pluck('id')->diff($keptIds);
        if ($staleIds->isNotEmpty()) {
            ProductVariant::whereIn('id', $staleIds)->delete();
        }

        $product->syncTotalStockFromVariants();
    }

    /**
     * Sinkronkan foto galeri tambahan produk.
     */
    private function syncGalleryImages(Request $request, Product $product): void
    {
        $deleteIds = array_filter(array_map('intval', (array) $request->input('delete_gallery_ids', [])));
        if (! empty($deleteIds)) {
            $toDelete = $product->images()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $img) {
                $rawPath = $img->getRawOriginal('image_path');
                if ($rawPath !== $product->getRawOriginal('image')) {
                    $this->deleteLocalProductFile($rawPath);
                }
                $img->delete();
            }
        }

        $nextOrder = ((int) $product->images()->max('sort_order')) + 1;

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $path = $file->store('products', 'public');
                $publicPath = '/storage/'.$path;

                $product->images()->create([
                    'image_path' => $publicPath,
                    'alt_text' => $product->getRawOriginal('name'),
                    'sort_order' => $nextOrder++,
                    'is_primary' => false,
                ]);
            }
        }

        foreach ((array) $request->input('gallery_urls', []) as $url) {
            $trimmedUrl = trim((string) $url);
            if ($trimmedUrl === '') {
                continue;
            }

            $product->images()->create([
                'image_path' => $trimmedUrl,
                'alt_text' => $product->getRawOriginal('name'),
                'sort_order' => $nextOrder++,
                'is_primary' => false,
            ]);
        }

        // Jika produk belum memiliki foto utama namun galeri terisi, promosikan foto pertama
        if (empty($product->getRawOriginal('image'))) {
            $firstImg = $product->images()->first();
            if ($firstImg) {
                $product->forceFill(['image' => $firstImg->getRawOriginal('image_path')])->saveQuietly();
                $firstImg->update(['is_primary' => true]);
            }
        }
    }

    /**
     * Hapus file lokal di disk public bila merupakan path produk lokal.
     */
    private function deleteLocalProductFile(?string $path): void
    {
        $trimmed = ltrim((string) $path, '/');
        if (str_starts_with($trimmed, 'storage/products/')) {
            Storage::disk('public')->delete(Str::after($trimmed, 'storage/'));
        }
    }
}
