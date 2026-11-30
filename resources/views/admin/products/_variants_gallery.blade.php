@php
    $existingVariants = old('variants');
    if (is_null($existingVariants) && isset($product) && $product->relationLoaded('variants')) {
        $existingVariants = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'color' => $v->color,
            'color_hex' => $v->resolved_color_hex,
            'size' => $v->size,
            'stock' => $v->stock,
            'sku' => $v->sku,
        ])->toArray();
    }
    $existingVariants = is_array($existingVariants) ? array_values($existingVariants) : [];
    $existingImages = (isset($product) && $product->relationLoaded('images')) ? $product->images : collect();
@endphp

<input type="hidden" name="variants_submitted" value="1">

<!-- Galeri Multi-Foto Tambahan -->
<div class="md:col-span-2 p-5 bg-stone-50/70 rounded-2xl border border-stone-200 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="text-xs font-bold text-stone-800 uppercase tracking-wider">Galeri Multi-Foto Produk</h3>
            <p class="text-[11px] text-stone-500 mt-0.5">Tambahkan beberapa sudut foto produk untuk ditampilkan pada thumbnail halaman detail.</p>
        </div>
    </div>

    @if ($existingImages->isNotEmpty())
        <div class="space-y-2">
            <span class="block text-[11px] font-semibold text-stone-700">Foto Galeri Tersimpan ({{ $existingImages->count() }})</span>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach ($existingImages as $img)
                    <div class="relative bg-white p-2 rounded-xl border border-stone-200 space-y-2">
                        <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full aspect-[4/5] object-cover rounded-lg bg-stone-100">
                        <label class="flex items-center space-x-1.5 text-[11px] text-rose-600 font-medium cursor-pointer">
                            <input type="checkbox" name="delete_gallery_ids[]" value="{{ $img->id }}" class="rounded border-stone-300 text-rose-600 focus:ring-rose-500">
                            <span>Hapus foto</span>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="galleryFilesInput" class="block text-[11px] font-semibold text-stone-700 mb-1.5">Upload Banyak Foto Sekaligus</label>
            <input type="file"
                   id="galleryFilesInput"
                   name="gallery_files[]"
                   multiple
                   accept="image/jpeg,image/png,image/webp,image/gif"
                   class="block w-full text-xs text-stone-700 bg-white border border-stone-300 rounded-xl file:mr-3 file:py-2 file:px-3.5 file:border-0 file:text-xs file:font-semibold file:bg-[#8B5E3C] file:text-white hover:file:bg-[#724b2f] cursor-pointer">
            <p class="text-[10px] text-stone-400 mt-1">Bisa memilih lebih dari 1 foto (JPG, PNG, WEBP, GIF, maks 5MB/file).</p>
            @error('gallery_files.*')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-[11px] font-semibold text-stone-700">Tambah Foto via URL (Opsional)</label>
                <button type="button" onclick="addGalleryUrlRow()" class="text-[11px] font-semibold text-[#8B5E3C] hover:underline cursor-pointer">+ Tambah URL</button>
            </div>
            <div id="gallery-url-rows" class="space-y-2">
                <input type="text" name="gallery_urls[]" placeholder="https://... atau /storage/products/..."
                       class="w-full px-3 py-2 text-xs bg-white border border-stone-300 rounded-xl focus:outline-none focus:border-[#8B5E3C]">
            </div>
        </div>
    </div>

    <div id="gallery-files-preview" class="hidden grid grid-cols-3 sm:grid-cols-6 gap-2 pt-2"></div>
</div>

<!-- Varian Warna & Ukuran Dinamis -->
<div class="md:col-span-2 p-5 bg-stone-50/70 rounded-2xl border border-stone-200 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="text-xs font-bold text-stone-800 uppercase tracking-wider">Varian Warna, Ukuran & Stok</h3>
            <p class="text-[11px] text-stone-500 mt-0.5">
                Jika varian diisi, total stok produk otomatis disinkronkan dari jumlah stok seluruh varian.
            </p>
        </div>
        <button type="button"
                onclick="addVariantRow()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
            <span>+ Tambah Varian</span>
        </button>
    </div>

    <div id="variants-rows-container" class="space-y-2.5">
        @foreach ($existingVariants as $idx => $variant)
            <div class="variant-row grid grid-cols-12 gap-2 items-center bg-white p-3 rounded-xl border border-stone-200">
                <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant['id'] ?? '' }}">
                <div class="col-span-12 sm:col-span-3">
                    <label class="block text-[10px] font-semibold text-stone-500 mb-1">Warna</label>
                    <input type="text" name="variants[{{ $idx }}][color]" value="{{ $variant['color'] ?? '' }}" placeholder="Earth Beige"
                           class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
                </div>
                <div class="col-span-4 sm:col-span-2">
                    <label class="block text-[10px] font-semibold text-stone-500 mb-1">Kode Warna</label>
                    <input type="color" name="variants[{{ $idx }}][color_hex]" value="{{ $variant['color_hex'] ?? '#D6C7B2' }}"
                           class="w-full h-8 p-0.5 border border-stone-300 rounded-lg bg-white cursor-pointer">
                </div>
                <div class="col-span-4 sm:col-span-2">
                    <label class="block text-[10px] font-semibold text-stone-500 mb-1">Ukuran</label>
                    <input type="text" name="variants[{{ $idx }}][size]" value="{{ $variant['size'] ?? '' }}" placeholder="M"
                           class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
                </div>
                <div class="col-span-4 sm:col-span-2">
                    <label class="block text-[10px] font-semibold text-stone-500 mb-1">Stok</label>
                    <input type="number" name="variants[{{ $idx }}][stock]" value="{{ $variant['stock'] ?? 0 }}" min="0"
                           class="variant-stock-input w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
                </div>
                <div class="col-span-9 sm:col-span-2">
                    <label class="block text-[10px] font-semibold text-stone-500 mb-1">SKU</label>
                    <input type="text" name="variants[{{ $idx }}][sku]" value="{{ $variant['sku'] ?? '' }}" placeholder="Opsional"
                           class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
                </div>
                <div class="col-span-3 sm:col-span-1 flex justify-end pt-4">
                    <button type="button" onclick="removeVariantRow(this)" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus Varian">
                        &times;
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex items-center justify-between text-[11px] text-stone-500 pt-1">
        <span id="variants-empty-hint" class="{{ count($existingVariants) > 0 ? 'hidden' : '' }}">
            Belum ada varian khusus. Produk akan menggunakan stok utama di atas dengan pilihan warna/ukuran default.
        </span>
        <span id="variants-total-summary" class="{{ count($existingVariants) === 0 ? 'hidden' : '' }} font-semibold text-stone-700">
            Total stok varian: <strong id="variants-total-count" class="text-[#8B5E3C]">0</strong> buah
        </span>
    </div>
</div>

<script>
    let variantRowIndex = {{ count($existingVariants) }};

    function addVariantRow() {
        const container = document.getElementById('variants-rows-container');
        if (!container) return;

        const idx = variantRowIndex++;
        const row = document.createElement('div');
        row.className = 'variant-row grid grid-cols-12 gap-2 items-center bg-white p-3 rounded-xl border border-stone-200';
        row.innerHTML = `
            <div class="col-span-12 sm:col-span-3">
                <label class="block text-[10px] font-semibold text-stone-500 mb-1">Warna</label>
                <input type="text" name="variants[${idx}][color]" placeholder="Earth Beige"
                       class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
            </div>
            <div class="col-span-4 sm:col-span-2">
                <label class="block text-[10px] font-semibold text-stone-500 mb-1">Kode Warna</label>
                <input type="color" name="variants[${idx}][color_hex]" value="#D6C7B2"
                       class="w-full h-8 p-0.5 border border-stone-300 rounded-lg bg-white cursor-pointer">
            </div>
            <div class="col-span-4 sm:col-span-2">
                <label class="block text-[10px] font-semibold text-stone-500 mb-1">Ukuran</label>
                <input type="text" name="variants[${idx}][size]" placeholder="M"
                       class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
            </div>
            <div class="col-span-4 sm:col-span-2">
                <label class="block text-[10px] font-semibold text-stone-500 mb-1">Stok</label>
                <input type="number" name="variants[${idx}][stock]" value="5" min="0"
                       class="variant-stock-input w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
            </div>
            <div class="col-span-9 sm:col-span-2">
                <label class="block text-[10px] font-semibold text-stone-500 mb-1">SKU</label>
                <input type="text" name="variants[${idx}][sku]" placeholder="Opsional"
                       class="w-full px-2.5 py-1.5 text-xs border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C]">
            </div>
            <div class="col-span-3 sm:col-span-1 flex justify-end pt-4">
                <button type="button" onclick="removeVariantRow(this)" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus Varian">
                    &times;
                </button>
            </div>
        `;
        container.appendChild(row);
        row.querySelector('.variant-stock-input')?.addEventListener('input', updateVariantsTotal);
        updateVariantsTotal();
    }

    function removeVariantRow(btn) {
        btn.closest('.variant-row')?.remove();
        updateVariantsTotal();
    }

    function updateVariantsTotal() {
        const rows = document.querySelectorAll('.variant-row');
        const emptyHint = document.getElementById('variants-empty-hint');
        const summary = document.getElementById('variants-total-summary');
        const countEl = document.getElementById('variants-total-count');

        if (rows.length === 0) {
            emptyHint?.classList.remove('hidden');
            summary?.classList.add('hidden');
            return;
        }

        emptyHint?.classList.add('hidden');
        summary?.classList.remove('hidden');

        let sum = 0;
        document.querySelectorAll('.variant-stock-input').forEach(inp => {
            sum += Math.max(0, parseInt(inp.value) || 0);
        });
        if (countEl) countEl.textContent = sum;
    }

    function addGalleryUrlRow() {
        const container = document.getElementById('gallery-url-rows');
        if (!container) return;
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'gallery_urls[]';
        input.placeholder = 'https://... atau /storage/products/...';
        input.className = 'w-full px-3 py-2 text-xs bg-white border border-stone-300 rounded-xl focus:outline-none focus:border-[#8B5E3C]';
        container.appendChild(input);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.variant-stock-input').forEach(inp => {
            inp.addEventListener('input', updateVariantsTotal);
        });
        updateVariantsTotal();

        const galleryFilesInput = document.getElementById('galleryFilesInput');
        const previewContainer = document.getElementById('gallery-files-preview');
        if (galleryFilesInput && previewContainer) {
            galleryFilesInput.addEventListener('change', function () {
                previewContainer.innerHTML = '';
                if (!this.files || this.files.length === 0) {
                    previewContainer.classList.add('hidden');
                    return;
                }
                Array.from(this.files).forEach(file => {
                    if (!file.type.startsWith('image/')) return;
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.alt = file.name;
                    img.className = 'w-full aspect-[4/5] object-cover rounded-lg border border-stone-200 bg-white';
                    previewContainer.appendChild(img);
                });
                previewContainer.classList.remove('hidden');
            });
        }
    });
</script>
