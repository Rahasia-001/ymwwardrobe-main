<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'original_price',
        'stock',
        'image',
        'tag',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_active' => 'boolean',
        'stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Sinkronkan kolom stock produk dengan jumlah total stok seluruh variannya jika varian tersedia.
     */
    public function syncTotalStockFromVariants(): void
    {
        if ($this->variants()->exists()) {
            $totalStock = (int) $this->variants()->sum('stock');
            $this->forceFill(['stock' => $totalStock])->saveQuietly();
        }
    }

    /**
     * Kumpulkan seluruh foto galeri produk (foto utama + foto tambahan) tanpa duplikat.
     *
     * @return array<int, array{id: ?int, url: string, alt: string, color: ?string, is_primary: bool}>
     */
    public function getGalleryImagesAttribute(): array
    {
        $gallery = [];
        $seenUrls = [];

        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();

        // Jika ada foto utama pada kolom products.image, tampilkan terlebih dahulu kecuali sudah ada di product_images
        if ($this->image) {
            $matchingPrimary = $images->firstWhere('image_path', $this->image);
            $gallery[] = [
                'id' => $matchingPrimary?->id,
                'url' => $this->image,
                'alt' => $matchingPrimary?->alt_text ?: ($this->name ?? 'YMW Wardrobe'),
                'color' => $matchingPrimary?->color,
                'is_primary' => true,
            ];
            $seenUrls[$this->image] = true;
        }

        foreach ($images as $img) {
            if (! $img->image_path || isset($seenUrls[$img->image_path])) {
                continue;
            }
            $gallery[] = [
                'id' => $img->id,
                'url' => $img->image_path,
                'alt' => $img->alt_text ?: ($this->name ?? 'YMW Wardrobe'),
                'color' => $img->color,
                'is_primary' => (bool) $img->is_primary && empty($gallery),
            ];
            $seenUrls[$img->image_path] = true;
        }

        return $gallery;
    }

    /**
     * Tentukan jenis panduan ukuran berdasarkan kategori produk (tops, dress, atau bottoms).
     */
    public function getSizeGuideTypeAttribute(): string
    {
        $categorySlug = strtolower((string) ($this->category?->slug ?? ''));
        $categoryName = strtolower((string) ($this->category?->getRawOriginal('name') ?? $this->category?->name ?? ''));
        $haystack = $categorySlug.' '.$categoryName;

        foreach (['celana', 'pants', 'trousers', 'bawahan', 'bottom', 'rok', 'skirt'] as $keyword) {
            if (str_contains($haystack, $keyword)) {
                return 'bottoms';
            }
        }

        foreach (['dress', 'gaun', 'terusan'] as $keyword) {
            if (str_contains($haystack, $keyword)) {
                return 'dress';
            }
        }

        return 'tops';
    }

    /**
     * Muat agregasi rata-rata rating dan jumlah ulasan secara efisien untuk daftar produk.
     */
    #[Scope]
    protected function withReviewStats(Builder $query): Builder
    {
        return $query
            ->withAvg(['reviews' => fn (Builder $reviewQuery) => $reviewQuery->where('is_visible', true)], 'rating')
            ->withCount(['reviews' => fn (Builder $reviewQuery) => $reviewQuery->where('is_visible', true)]);
    }

    public function getAverageRatingAttribute(): float
    {
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['reviews_avg_rating'] ?? 0), 1);
        }

        if ($this->relationLoaded('reviews')) {
            return round((float) ($this->reviews->where('is_visible', true)->avg('rating') ?? 0), 1);
        }

        return round((float) ($this->reviews()->visible()->avg('rating') ?? 0), 1);
    }

    public function getReviewCountAttribute(): int
    {
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int) ($this->attributes['reviews_count'] ?? 0);
        }

        if ($this->relationLoaded('reviews')) {
            return $this->reviews->where('is_visible', true)->count();
        }

        return $this->reviews()->visible()->count();
    }

    public function getNameAttribute(?string $value): ?string
    {
        return $this->translatedAttribute('name', $value);
    }

    public function getDescriptionAttribute(?string $value): ?string
    {
        return $this->translatedAttribute('description', $value);
    }

    /**
     * Ambil terjemahan atribut produk saat locale aktif berbahasa Inggris tanpa kolom terpisah di database.
     */
    private function translatedAttribute(string $field, ?string $fallback): ?string
    {
        if (app()->getLocale() === 'en') {
            $slug = $this->attributes['slug'] ?? null;
            if ($slug) {
                $translations = trans('products', [], 'en');
                if (is_array($translations) && ! empty($translations[$slug][$field])) {
                    return $translations[$slug][$field];
                }
            }
        }

        return $fallback;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function getImageAttribute($value): ?string
    {
        if (! $value) {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/storage/')) {
            return $value;
        }

        if (str_starts_with($value, 'storage/')) {
            return '/'.$value;
        }

        if (str_starts_with($value, 'products/')) {
            return '/storage/'.$value;
        }

        return $value;
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        return $this->original_price ? 'Rp '.number_format($this->original_price, 0, ',', '.') : null;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return ! is_null($this->original_price) && $this->original_price > $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->is_on_sale) {
            return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
        }

        return 0;
    }
}
