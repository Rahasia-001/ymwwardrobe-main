<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Tampilkan Daftar Kategori Busana.
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products')->latest();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('slug', 'like', "%{$keyword}%");
            });
        }

        $categories = $query->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Tampilkan Formulir Tambah Kategori Baru.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Simpan Kategori Baru ke Database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan, silakan gunakan nama lain.',
            'slug.unique' => 'Slug URL sudah digunakan, silakan buat slug yang berbeda.',
            'image_file.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus berupa JPG, PNG, WEBP, atau GIF.',
            'image_file.max' => 'Ukuran gambar maksimal adalah 5MB.',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('categories', 'public');
            $validated['image'] = '/storage/'.$path;
        }

        unset($validated['image_file']);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $count = 1;
            while (Category::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$count++;
            }
            $validated['slug'] = $slug;
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Tampilkan Formulir Edit Kategori.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Perbarui Data Kategori.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'required|string|max:255|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_image' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
            'slug.required' => 'Slug URL kategori wajib diisi.',
            'slug.unique' => 'Slug URL sudah digunakan oleh kategori lain.',
            'image_file.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus berupa JPG, PNG, WEBP, atau GIF.',
            'image_file.max' => 'Ukuran gambar maksimal adalah 5MB.',
        ]);

        if ($request->boolean('remove_image')) {
            $oldImage = ltrim((string) $category->getRawOriginal('image'), '/');
            if (str_starts_with($oldImage, 'storage/categories/')) {
                Storage::disk('public')->delete(Str::after($oldImage, 'storage/'));
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image_file')) {
            $oldImage = ltrim((string) $category->getRawOriginal('image'), '/');
            if (str_starts_with($oldImage, 'storage/categories/')) {
                Storage::disk('public')->delete(Str::after($oldImage, 'storage/'));
            }

            $path = $request->file('image_file')->store('categories', 'public');
            $validated['image'] = '/storage/'.$path;
        } elseif ($request->filled('image')) {
            if ($category->getRawOriginal('image') && $category->getRawOriginal('image') !== $validated['image']) {
                $oldImage = ltrim((string) $category->getRawOriginal('image'), '/');
                if (str_starts_with($oldImage, 'storage/categories/')) {
                    Storage::disk('public')->delete(Str::after($oldImage, 'storage/'));
                }
            }
            $validated['image'] = $request->input('image');
        } else {
            $validated['image'] = $category->getRawOriginal('image');
        }

        unset($validated['image_file'], $validated['remove_image']);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Data kategori berhasil diperbarui!');
    }

    /**
     * Hapus Kategori dengan Proteksi Keterkaitan Produk.
     */
    public function destroy(Category $category)
    {
        $productsCount = $category->products()->count();

        if ($productsCount > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena masih digunakan oleh {$productsCount} produk. Silakan ubah atau hapus produk terkait terlebih dahulu.");
        }

        $oldImage = ltrim((string) $category->getRawOriginal('image'), '/');
        if (str_starts_with($oldImage, 'storage/categories/')) {
            Storage::disk('public')->delete(Str::after($oldImage, 'storage/'));
        }

        $categoryName = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$categoryName}' berhasil dihapus.");
    }
}
