<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductVariantGeneratorService
{
    /**
     * Curated color palette for fallback GD garment sampling and complementary pairings.
     *
     * @var array<string, array{rgb: array{int, int, int}, hex: string, secondary: string}>
     */
    private const COLOR_PALETTE = [
        'Pure White' => ['rgb' => [248, 248, 246], 'hex' => '#F8F8F6', 'secondary' => 'Earth Beige'],
        'Off-White Ivory' => ['rgb' => [244, 242, 236], 'hex' => '#F5F5F4', 'secondary' => 'Earth Beige'],
        'Earth Beige' => ['rgb' => [214, 199, 178], 'hex' => '#D6C7B2', 'secondary' => 'Warm Brown'],
        'Butter Yellow' => ['rgb' => [235, 214, 136], 'hex' => '#E6D587', 'secondary' => 'Off-White Ivory'],
        'Warm Brown' => ['rgb' => [139, 94, 60], 'hex' => '#8B5E3C', 'secondary' => 'Earth Beige'],
        'Terracotta' => ['rgb' => [194, 109, 83], 'hex' => '#C26D53', 'secondary' => 'Off-White Ivory'],
        'Dusty Pink' => ['rgb' => [235, 185, 190], 'hex' => '#E4AEB2', 'secondary' => 'Off-White Ivory'],
        'Crimson Red' => ['rgb' => [190, 35, 45], 'hex' => '#C8232C', 'secondary' => 'Onyx Black'],
        'Sage Green' => ['rgb' => [185, 200, 165], 'hex' => '#9CAF88', 'secondary' => 'Off-White Ivory'],
        'Olive Khaki' => ['rgb' => [120, 118, 96], 'hex' => '#7C7864', 'secondary' => 'Earth Beige'],
        'Emerald Green' => ['rgb' => [18, 155, 85], 'hex' => '#10A352', 'secondary' => 'Onyx Black'],
        'Slate Blue' => ['rgb' => [135, 160, 180], 'hex' => '#8DA4B5', 'secondary' => 'Off-White Ivory'],
        'Midnight Navy' => ['rgb' => [35, 55, 95], 'hex' => '#1E3A5F', 'secondary' => 'Off-White Ivory'],
        'Indigo Purple' => ['rgb' => [94, 91, 142], 'hex' => '#5E5B8E', 'secondary' => 'Earth Beige'],
        'Charcoal Gray' => ['rgb' => [82, 82, 80], 'hex' => '#4A4A48', 'secondary' => 'Off-White Ivory'],
        'Onyx Black' => ['rgb' => [28, 25, 23], 'hex' => '#1C1917', 'secondary' => 'Earth Beige'],
    ];

    /**
     * Generates and persists photo-matched variants and gallery images for a product.
     *
     * @return array{
     *     skipped: bool,
     *     variants_created: int,
     *     images_created: int,
     *     primary_color: string,
     *     primary_hex: string,
     *     source: string
     * }
     */
    public function generateForProduct(Product $product, bool $force = false, bool $generateFiles = true): array
    {
        $hasVariants = $product->variants()->exists();
        $hasImages = $product->images()->exists();

        if (! $force && $hasVariants && $hasImages) {
            $firstVariant = $product->variants()->orderBy('id')->first();

            return [
                'skipped' => true,
                'variants_created' => 0,
                'images_created' => 0,
                'primary_color' => (string) ($firstVariant?->color ?? 'Earth Beige'),
                'primary_hex' => (string) ($firstVariant?->color_hex ?? '#D6C7B2'),
                'source' => 'existing',
            ];
        }

        $profile = $this->resolveProductProfile($product);
        $slug = $product->slug ?: ('product-'.$product->id);
        $detailImageUrl = null;

        if ($product->image) {
            if ($generateFiles) {
                $detailImageUrl = $this->ensureDetailImage(
                    sourceUrl: $product->image,
                    slug: $slug,
                    yCenterRatio: $profile['detail_y_ratio'],
                    zoom: $profile['detail_zoom'],
                    force: $force,
                );
            } else {
                $candidateDetailUrl = '/storage/products/'.$slug.'-detail.jpg';
                $detailImageUrl = $this->publicAssetExists($candidateDetailUrl) ? $candidateDetailUrl : null;
            }
        }

        return DB::transaction(function () use ($product, $force, $hasVariants, $hasImages, $profile, $detailImageUrl): array {
            $imagesCreated = 0;
            $variantsCreated = 0;

            if ($force || ! $hasImages) {
                if ($force) {
                    $product->images()->delete();
                }

                $imagesCreated = $this->seedProductImages($product, $profile, $detailImageUrl);
            }

            if ($force || ! $hasVariants) {
                if ($force) {
                    $product->variants()->delete();
                }

                $variantsCreated = $this->seedProductVariants($product, $profile);
            }

            return [
                'skipped' => false,
                'variants_created' => $variantsCreated,
                'images_created' => $imagesCreated,
                'primary_color' => $profile['primary_color'],
                'primary_hex' => $profile['primary_hex'],
                'source' => $profile['source'],
            ];
        });
    }

    /**
     * Resolves color profile, sizes, and secondary gallery metadata from curated map or GD photo analysis.
     *
     * @return array{
     *     primary_color: string,
     *     primary_hex: string,
     *     secondary_color: string,
     *     secondary_hex: string,
     *     sizes: array<int, string>,
     *     extra_gallery: array<int, array{url: string, alt: string, color: ?string}>,
     *     detail_alt: string,
     *     detail_y_ratio: float,
     *     detail_zoom: float,
     *     source: string
     * }
     */
    public function resolveProductProfile(Product $product): array
    {
        $catalog = $this->curatedCatalogProfiles();

        if ($product->slug && isset($catalog[$product->slug])) {
            $entry = $catalog[$product->slug];

            return [
                'primary_color' => $entry['primary_color'],
                'primary_hex' => $entry['primary_hex'],
                'secondary_color' => $entry['secondary_color'],
                'secondary_hex' => $entry['secondary_hex'],
                'sizes' => $entry['sizes'],
                'extra_gallery' => $entry['extra_gallery'] ?? [],
                'detail_alt' => $entry['detail_alt'] ?? ($product->name.' — Detail Tekstur & Jahitan'),
                'detail_y_ratio' => $entry['detail_y_ratio'] ?? 0.50,
                'detail_zoom' => $entry['detail_zoom'] ?? 0.56,
                'source' => 'catalog',
            ];
        }

        $detected = $this->analyzeDominantGarmentColor($product->image);
        $secondaryName = self::COLOR_PALETTE[$detected['name']]['secondary'] ?? 'Earth Beige';

        if ($secondaryName === $detected['name']) {
            $secondaryName = 'Onyx Black';
        }

        return [
            'primary_color' => $detected['name'],
            'primary_hex' => $detected['hex'],
            'secondary_color' => $secondaryName,
            'secondary_hex' => self::COLOR_PALETTE[$secondaryName]['hex'] ?? ProductVariant::resolveColorHex($secondaryName),
            'sizes' => $this->defaultSizesForProduct($product),
            'extra_gallery' => [],
            'detail_alt' => ($product->name ?: 'Produk').' — Detail Tekstur & Jahitan',
            'detail_y_ratio' => 0.50,
            'detail_zoom' => 0.56,
            'source' => $detected['source'],
        ];
    }

    /**
     * Analyzes central garment pixels via PHP GD and matches them to the closest named color.
     *
     * @return array{name: string, hex: string, source: string}
     */
    public function analyzeDominantGarmentColor(?string $imageUrl): array
    {
        $binary = $this->readImageBinary($imageUrl);

        if ($binary === null || ! function_exists('imagecreatefromstring')) {
            return [
                'name' => 'Earth Beige',
                'hex' => '#D6C7B2',
                'source' => 'fallback',
            ];
        }

        $image = @imagecreatefromstring($binary);

        if ($image === false) {
            return [
                'name' => 'Earth Beige',
                'hex' => '#D6C7B2',
                'source' => 'fallback',
            ];
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width < 10 || $height < 10) {
            imagedestroy($image);

            return [
                'name' => 'Earth Beige',
                'hex' => '#D6C7B2',
                'source' => 'fallback',
            ];
        }

        $bgSample = $this->sampleRegionAverageRgb(
            $image,
            (int) ($width * 0.04),
            (int) ($width * 0.14),
            (int) ($height * 0.04),
            (int) ($height * 0.14),
            4
        );

        $rTotal = 0;
        $gTotal = 0;
        $bTotal = 0;
        $sampleCount = 0;

        $xStart = (int) ($width * 0.34);
        $xEnd = (int) ($width * 0.66);
        $yStart = (int) ($height * 0.28);
        $yEnd = (int) ($height * 0.68);
        $stepX = max(2, (int) (($xEnd - $xStart) / 24));
        $stepY = max(2, (int) (($yEnd - $yStart) / 24));

        for ($y = $yStart; $y <= $yEnd; $y += $stepY) {
            for ($x = $xStart; $x <= $xEnd; $x += $stepX) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                // Prioritize torso pixels that stand out from the corner background unless color is similar.
                $distToBg = abs($r - $bgSample[0]) + abs($g - $bgSample[1]) + abs($b - $bgSample[2]);
                $weight = $distToBg > 45 ? 3 : 1;

                $rTotal += $r * $weight;
                $gTotal += $g * $weight;
                $bTotal += $b * $weight;
                $sampleCount += $weight;
            }
        }

        imagedestroy($image);

        if ($sampleCount === 0) {
            return [
                'name' => 'Earth Beige',
                'hex' => '#D6C7B2',
                'source' => 'fallback',
            ];
        }

        $avgR = (int) round($rTotal / $sampleCount);
        $avgG = (int) round($gTotal / $sampleCount);
        $avgB = (int) round($bTotal / $sampleCount);

        $closestName = $this->matchClosestColorName($avgR, $avgG, $avgB);
        $hex = sprintf('#%02X%02X%02X', $avgR, $avgG, $avgB);

        return [
            'name' => $closestName,
            'hex' => $hex,
            'source' => 'gd-sampled',
        ];
    }

    /**
     * Creates a 4:5 garment texture/bodice detail JPEG in storage/app/public/products/ and returns its URL.
     */
    public function ensureDetailImage(
        string $sourceUrl,
        string $slug,
        float $yCenterRatio = 0.50,
        float $zoom = 0.56,
        bool $force = false,
    ): ?string {
        $relativeDetailPath = 'products/'.$slug.'-detail.jpg';
        $publicDetailUrl = '/storage/'.$relativeDetailPath;

        if (! $force && Storage::disk('public')->exists($relativeDetailPath)) {
            return $publicDetailUrl;
        }

        $binary = $this->readImageBinary($sourceUrl);

        if ($binary === null || ! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
            return null;
        }

        $src = @imagecreatefromstring($binary);

        if ($src === false) {
            return null;
        }

        $srcWidth = imagesx($src);
        $srcHeight = imagesy($src);

        if ($srcWidth < 40 || $srcHeight < 40) {
            imagedestroy($src);

            return null;
        }

        $targetRatio = 4 / 5;
        $cropWidth = (int) round($srcWidth * $zoom);
        $cropHeight = (int) round($cropWidth / $targetRatio);

        if ($cropHeight > (int) ($srcHeight * 0.85)) {
            $cropHeight = (int) round($srcHeight * 0.72);
            $cropWidth = (int) round($cropHeight * $targetRatio);
        }

        $cropWidth = max(40, min($cropWidth, $srcWidth));
        $cropHeight = max(50, min($cropHeight, $srcHeight));

        $srcX = (int) round(($srcWidth - $cropWidth) * 0.5);
        $srcY = (int) round(($srcHeight * $yCenterRatio) - ($cropHeight * 0.5));
        $srcX = max(0, min($srcX, $srcWidth - $cropWidth));
        $srcY = max(0, min($srcY, $srcHeight - $cropHeight));

        $outWidth = 800;
        $outHeight = 1000;
        $dst = imagecreatetruecolor($outWidth, $outHeight);

        if ($dst === false) {
            imagedestroy($src);

            return null;
        }

        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $outWidth, $outHeight, $cropWidth, $cropHeight);

        ob_start();
        imagejpeg($dst, null, 90);
        $jpegBinary = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        if (! is_string($jpegBinary) || $jpegBinary === '') {
            return null;
        }

        Storage::disk('public')->put($relativeDetailPath, $jpegBinary);

        return $publicDetailUrl;
    }

    /**
     * Inserts gallery ProductImage records including primary, secondary colorway/angle, and detail photos.
     *
     * @param  array{
     *     primary_color: string,
     *     secondary_color: string,
     *     extra_gallery: array<int, array{url: string, alt: string, color: ?string}>,
     *     detail_alt: string
     * }  $profile
     */
    private function seedProductImages(Product $product, array $profile, ?string $detailImageUrl): int
    {
        $count = 0;
        $sortOrder = 0;
        $seenUrls = [];

        if ($product->image) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $product->image,
                'alt_text' => ($product->name ?: 'Produk').' — '.$profile['primary_color'],
                'color' => $profile['primary_color'],
                'sort_order' => $sortOrder++,
                'is_primary' => true,
            ]);
            $seenUrls[$product->image] = true;
            $count++;
        }

        foreach ($profile['extra_gallery'] as $extra) {
            $url = $extra['url'];

            if (isset($seenUrls[$url]) || ! $this->publicAssetExists($url)) {
                continue;
            }

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $url,
                'alt_text' => ($product->name ?: 'Produk').' — '.$extra['alt'],
                'color' => $extra['color'],
                'sort_order' => $sortOrder++,
                'is_primary' => $count === 0,
            ]);
            $seenUrls[$url] = true;
            $count++;
        }

        if ($detailImageUrl && ! isset($seenUrls[$detailImageUrl]) && $this->publicAssetExists($detailImageUrl)) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $detailImageUrl,
                'alt_text' => $profile['detail_alt'],
                'color' => null,
                'sort_order' => $sortOrder++,
                'is_primary' => $count === 0,
            ]);
            $count++;
        }

        return $count;
    }

    /**
     * Creates ProductVariant rows across primary and secondary colors whose stock strictly sums to $product->stock.
     *
     * @param  array{
     *     primary_color: string,
     *     primary_hex: string,
     *     secondary_color: string,
     *     secondary_hex: string,
     *     sizes: array<int, string>
     * }  $profile
     */
    private function seedProductVariants(Product $product, array $profile): int
    {
        $colors = [
            ['name' => $profile['primary_color'], 'hex' => $profile['primary_hex'], 'is_primary' => true],
            ['name' => $profile['secondary_color'], 'hex' => $profile['secondary_hex'], 'is_primary' => false],
        ];

        $combinations = [];

        foreach ($colors as $color) {
            foreach ($profile['sizes'] as $sizeIndex => $size) {
                $combinations[] = [
                    'color' => $color['name'],
                    'color_hex' => $color['hex'],
                    'size' => $size,
                    'weight' => ($color['is_primary'] ? 2 : 1) + ($sizeIndex === 1 ? 1 : 0),
                ];
            }
        }

        $stocks = $this->allocateStockAcrossVariants((int) $product->stock, $combinations);

        foreach ($combinations as $idx => $combo) {
            $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $combo['color']) ?: 'CLR', 0, 8));
            $sizeCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $combo['size']) ?: 'STD');

            ProductVariant::create([
                'product_id' => $product->id,
                'size' => $combo['size'],
                'color' => $combo['color'],
                'color_hex' => $combo['color_hex'],
                'stock' => $stocks[$idx],
                'sku' => sprintf('YMW-%03d-%s-%s', $product->id, $colorCode, $sizeCode),
            ]);
        }

        return count($combinations);
    }

    /**
     * Distributes total product stock across weighted variants without changing the exact aggregate sum.
     *
     * @param  array<int, array{color: string, color_hex: string, size: string, weight: int}>  $combinations
     * @return array<int, int>
     */
    private function allocateStockAcrossVariants(int $totalStock, array $combinations): array
    {
        $count = count($combinations);

        if ($count === 0) {
            return [];
        }

        $allocations = array_fill(0, $count, 0);

        if ($totalStock <= 0) {
            return $allocations;
        }

        if ($totalStock <= $count) {
            for ($i = 0; $i < $totalStock; $i++) {
                $allocations[$i] = 1;
            }

            return $allocations;
        }

        $totalWeight = array_sum(array_column($combinations, 'weight'));
        $assigned = 0;

        foreach ($combinations as $idx => $combo) {
            $share = (int) floor(($totalStock * $combo['weight']) / max(1, $totalWeight));
            $allocations[$idx] = max(1, $share);
            $assigned += $allocations[$idx];
        }

        // Trim any overshoot caused by enforcing min 1 per variant when totalStock is slightly above count.
        while ($assigned > $totalStock) {
            $reduced = false;

            for ($i = $count - 1; $i >= 0 && $assigned > $totalStock; $i--) {
                if ($allocations[$i] > 1) {
                    $allocations[$i]--;
                    $assigned--;
                    $reduced = true;
                }
            }

            if (! $reduced) {
                for ($i = $count - 1; $i >= 0 && $assigned > $totalStock; $i--) {
                    if ($allocations[$i] > 0) {
                        $allocations[$i]--;
                        $assigned--;
                    }
                }
            }
        }

        // Distribute remaining stock starting from primary colorway weighted sizes.
        $cursor = 0;

        while ($assigned < $totalStock) {
            $allocations[$cursor % $count]++;
            $assigned++;
            $cursor++;
        }

        return $allocations;
    }

    /**
     * Determines category-appropriate garment sizes for dynamic products.
     *
     * @return array<int, string>
     */
    private function defaultSizesForProduct(Product $product): array
    {
        return match ($product->size_guide_type) {
            'bottoms' => ['S', 'M', 'L', 'XL'],
            'dress' => ['S', 'M', 'L'],
            default => ['S', 'M', 'L', 'All Size'],
        };
    }

    /**
     * Reads raw image bytes from the public Storage disk or public/ directory.
     */
    private function readImageBinary(?string $imageUrl): ?string
    {
        $relative = $this->toPublicDiskRelativePath($imageUrl);

        if ($relative !== null && Storage::disk('public')->exists($relative)) {
            $contents = Storage::disk('public')->get($relative);

            return is_string($contents) && $contents !== '' ? $contents : null;
        }

        if ($imageUrl) {
            $localPath = public_path(ltrim($imageUrl, '/'));

            if (is_file($localPath) && is_readable($localPath)) {
                $contents = @file_get_contents($localPath);

                return is_string($contents) && $contents !== '' ? $contents : null;
            }
        }

        return null;
    }

    /**
     * Checks whether a public storage asset or static public file exists.
     */
    private function publicAssetExists(string $url): bool
    {
        $relative = $this->toPublicDiskRelativePath($url);

        if ($relative !== null && Storage::disk('public')->exists($relative)) {
            return true;
        }

        return is_file(public_path(ltrim($url, '/')));
    }

    /**
     * Converts a /storage/... URL into a relative path within Storage::disk('public').
     */
    private function toPublicDiskRelativePath(?string $imageUrl): ?string
    {
        if (! $imageUrl) {
            return null;
        }

        if (Str::startsWith($imageUrl, '/storage/')) {
            return ltrim(Str::after($imageUrl, '/storage/'), '/');
        }

        if (Str::startsWith($imageUrl, 'storage/')) {
            return ltrim(Str::after($imageUrl, 'storage/'), '/');
        }

        if (! Str::startsWith($imageUrl, ['http://', 'https://'])) {
            return ltrim($imageUrl, '/');
        }

        return null;
    }

    /**
     * Averages RGB channels inside a small rectangular sample region.
     *
     * @return array{int, int, int}
     */
    private function sampleRegionAverageRgb(\GdImage $image, int $xStart, int $xEnd, int $yStart, int $yEnd, int $step): array
    {
        $rSum = 0;
        $gSum = 0;
        $bSum = 0;
        $count = 0;

        for ($y = max(0, $yStart); $y <= $yEnd; $y += $step) {
            for ($x = max(0, $xStart); $x <= $xEnd; $x += $step) {
                $rgb = imagecolorat($image, $x, $y);
                $rSum += ($rgb >> 16) & 0xFF;
                $gSum += ($rgb >> 8) & 0xFF;
                $bSum += $rgb & 0xFF;
                $count++;
            }
        }

        if ($count === 0) {
            return [255, 255, 255];
        }

        return [
            (int) round($rSum / $count),
            (int) round($gSum / $count),
            (int) round($bSum / $count),
        ];
    }

    /**
     * Finds the nearest named color in the palette using perceptual squared RGB distance.
     */
    private function matchClosestColorName(int $r, int $g, int $b): string
    {
        $bestName = 'Earth Beige';
        $bestDistance = PHP_FLOAT_MAX;

        foreach (self::COLOR_PALETTE as $name => $spec) {
            [$pr, $pg, $pb] = $spec['rgb'];
            $distance = (2 * (($r - $pr) ** 2)) + (4 * (($g - $pg) ** 2)) + (3 * (($b - $pb) ** 2));

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestName = $name;
            }
        }

        return $bestName;
    }

    /**
     * Curated catalog color & gallery definitions verified against all 28 product photographs.
     *
     * @return array<string, array{
     *     primary_color: string,
     *     primary_hex: string,
     *     secondary_color: string,
     *     secondary_hex: string,
     *     sizes: array<int, string>,
     *     extra_gallery?: array<int, array{url: string, alt: string, color: ?string}>,
     *     detail_alt?: string,
     *     detail_y_ratio?: float,
     *     detail_zoom?: float
     * }>
     */
    private function curatedCatalogProfiles(): array
    {
        return [
            'chloe-off-shoulder-floral-lace-blouse' => [
                'primary_color' => 'Pure White',
                'primary_hex' => '#F8F8F6',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/chloe-off-shoulder-lace-blouse-beige.jpg',
                        'alt' => 'Varian Warna Earth Beige',
                        'color' => 'Earth Beige',
                    ],
                ],
                'detail_alt' => 'Detail Renda Floral & Tali Serut Depan',
                'detail_y_ratio' => 0.46,
            ],
            'executive-tailored-black-blazer' => [
                'primary_color' => 'Onyx Black',
                'primary_hex' => '#1C1917',
                'secondary_color' => 'Warm Brown',
                'secondary_hex' => '#7A543E',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/executive-tailored-brown-blazer.jpg',
                        'alt' => 'Varian Warna Warm Brown',
                        'color' => 'Warm Brown',
                    ],
                ],
                'detail_alt' => 'Detail Kerah Notch & Kancing Terstruktur',
                'detail_y_ratio' => 0.44,
            ],
            'square-neck-ribbed-knit-onyx-black' => [
                'primary_color' => 'Onyx Black',
                'primary_hex' => '#1C1917',
                'secondary_color' => 'Sage Green',
                'secondary_hex' => '#C9D1B3',
                'sizes' => ['S', 'M', 'L', 'All Size'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/square-neck-ribbed-knit-sage.jpg',
                        'alt' => 'Referensi Warna Sage Green',
                        'color' => 'Sage Green',
                    ],
                ],
                'detail_alt' => 'Detail Tekstur Rajut Ribbed & Garis Leher Persegi',
                'detail_y_ratio' => 0.44,
            ],
            'emerald-lace-trim-cropped-cardigan' => [
                'primary_color' => 'Emerald Green',
                'primary_hex' => '#10A352',
                'secondary_color' => 'Onyx Black',
                'secondary_hex' => '#1C1917',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail List Renda & Rajutan Kardigan',
                'detail_y_ratio' => 0.46,
            ],
            'olive-utility-cargo-pants' => [
                'primary_color' => 'Olive Khaki',
                'primary_hex' => '#7C7864',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/olive-pocket-relaxed-cargo-trousers.jpg',
                        'alt' => 'Detail Saku Utility & Potongan Santai',
                        'color' => 'Olive Khaki',
                    ],
                ],
                'detail_alt' => 'Detail Saku Kargo & Serat Twill',
                'detail_y_ratio' => 0.52,
            ],
            'crimson-chain-cold-shoulder-blouse' => [
                'primary_color' => 'Crimson Red',
                'primary_hex' => '#C8232C',
                'secondary_color' => 'Onyx Black',
                'secondary_hex' => '#1C1917',
                'sizes' => ['M', 'L', 'XL'],
                'detail_alt' => 'Detail Strap Rantai Emas & Potongan Bahu',
                'detail_y_ratio' => 0.45,
            ],
            'kalea-embroidered-collar-blouse' => [
                'primary_color' => 'Off-White Ivory',
                'primary_hex' => '#F4F4F2',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Bordir Kerah & Kancing Depan',
                'detail_y_ratio' => 0.46,
            ],
            'seraphina-minimalist-linen-midi-dress' => [
                'primary_color' => 'Pure White',
                'primary_hex' => '#F5F6F8',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L', 'All Size'],
                'detail_alt' => 'Detail Serat Linen & Jatuh Rok Midi',
                'detail_y_ratio' => 0.50,
            ],
            'sakura-blossom-lightweight-bomber-jacket' => [
                'primary_color' => 'Sakura Pink',
                'primary_hex' => '#F3C2C6',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Ritsleting Depan & Jahitan Bomber',
                'detail_y_ratio' => 0.48,
            ],
            'olive-pocket-relaxed-cargo-trousers' => [
                'primary_color' => 'Olive Khaki',
                'primary_hex' => '#7D7765',
                'secondary_color' => 'Warm Brown',
                'secondary_hex' => '#8B5E3C',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/olive-utility-cargo-pants.jpg',
                        'alt' => 'Tampilan Siluet Celana Cargo',
                        'color' => 'Olive Khaki',
                    ],
                ],
                'detail_alt' => 'Detail Kantong Samping & Ban Pinggang',
                'detail_y_ratio' => 0.50,
            ],
            'coastal-breeze-stripe-chiffon-blouse' => [
                'primary_color' => 'Teal Mauve Stripe',
                'primary_hex' => '#2B939D',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['M', 'L', 'All Size'],
                'detail_alt' => 'Detail Motif Garis & Bahan Sifon Ringan',
                'detail_y_ratio' => 0.48,
            ],
            'candy-pastel-hooded-windbreaker' => [
                'primary_color' => 'Pastel Multi',
                'primary_hex' => '#A6D5E2',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Colorblock Pastel & Tali Hoodie',
                'detail_y_ratio' => 0.46,
            ],
            'nautical-two-tone-sailor-dress' => [
                'primary_color' => 'Mustard Navy',
                'primary_hex' => '#C9A45E',
                'secondary_color' => 'Midnight Navy',
                'secondary_hex' => '#1E3A5F',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Kerah Sailor & Lipit Pinggang',
                'detail_y_ratio' => 0.48,
            ],
            'sunny-illustrated-pocket-shirt' => [
                'primary_color' => 'Butter Yellow',
                'primary_hex' => '#F3E9AD',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['M', 'L', 'All Size'],
                'detail_alt' => 'Detail Ilustrasi Saku & Tekstur Katun',
                'detail_y_ratio' => 0.46,
            ],
            'slate-blue-oriental-button-top' => [
                'primary_color' => 'Slate Blue',
                'primary_hex' => '#8DA4B5',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Kancing Oriental & Tekstur Tenun',
                'detail_y_ratio' => 0.46,
            ],
            'magnolia-floral-lightweight-zip-jacket' => [
                'primary_color' => 'Ivory Floral',
                'primary_hex' => '#F0ECEB',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Motif Floral Magnolia & Ritsleting',
                'detail_y_ratio' => 0.48,
            ],
            'sheer-layering-utility-shirt' => [
                'primary_color' => 'Sheer White',
                'primary_hex' => '#F3F5F4',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['M', 'L', 'All Size'],
                'detail_alt' => 'Detail Bahan Sheer & Saku Dada Ganda',
                'detail_y_ratio' => 0.46,
            ],
            'square-neck-ribbed-knit-sage-green' => [
                'primary_color' => 'Sage Green',
                'primary_hex' => '#C9D1B3',
                'secondary_color' => 'Onyx Black',
                'secondary_hex' => '#1C1917',
                'sizes' => ['S', 'M', 'L', 'All Size'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/square-neck-ribbed-knit-black.jpg',
                        'alt' => 'Referensi Warna Onyx Black',
                        'color' => 'Onyx Black',
                    ],
                ],
                'detail_alt' => 'Detail Tekstur Rajut Ribbed Sage Green',
                'detail_y_ratio' => 0.45,
            ],
            'terracotta-flutter-sleeve-knit-top' => [
                'primary_color' => 'Terracotta',
                'primary_hex' => '#BE6A58',
                'secondary_color' => 'Onyx Black',
                'secondary_hex' => '#1C1917',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Lengan Flutter & Rajutan Lembut',
                'detail_y_ratio' => 0.46,
            ],
            'mint-breeze-lace-shoulder-top' => [
                'primary_color' => 'Pastel Mint',
                'primary_hex' => '#DAE3CD',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Bahu Renda & Warna Pastel Mint',
                // Focus strictly on upper bodice to keep crop away from bottom-left photo label.
                'detail_y_ratio' => 0.42,
                'detail_zoom' => 0.50,
            ],
            'olive-floral-layered-chiffon-blouse' => [
                'primary_color' => 'Olive Leaf',
                'primary_hex' => '#8FB16E',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Sifon Bertumpuk & Motif Daun',
                'detail_y_ratio' => 0.47,
            ],
            'safari-leopard-ruffle-blouse' => [
                'primary_color' => 'Warm Leopard',
                'primary_hex' => '#B59F84',
                'secondary_color' => 'Warm Brown',
                'secondary_hex' => '#8B5E3C',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Ruffle Depan & Motif Leopard',
                'detail_y_ratio' => 0.47,
            ],
            'dusty-pink-criss-cross-knit-top' => [
                'primary_color' => 'Dusty Pink',
                'primary_hex' => '#F3C7C6',
                'secondary_color' => 'Midnight Navy',
                'secondary_hex' => '#2B286E',
                'sizes' => ['S', 'M', 'L'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/navy-criss-cross-knit-top.jpg',
                        'alt' => 'Referensi Warna Midnight Navy',
                        'color' => 'Midnight Navy',
                    ],
                ],
                'detail_alt' => 'Detail Kerah Silang Criss-Cross & Rajut',
                'detail_y_ratio' => 0.45,
            ],
            'midnight-navy-criss-cross-knit-top' => [
                'primary_color' => 'Midnight Navy',
                'primary_hex' => '#2B286E',
                'secondary_color' => 'Dusty Pink',
                'secondary_hex' => '#F3C7C6',
                'sizes' => ['S', 'M', 'L'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/dusty-pink-criss-cross-knit-top.jpg',
                        'alt' => 'Referensi Warna Dusty Pink',
                        'color' => 'Dusty Pink',
                    ],
                ],
                'detail_alt' => 'Detail Kerah Silang & Anyaman Rajut Navy',
                'detail_y_ratio' => 0.45,
            ],
            'terracotta-open-knit-sweater-vest' => [
                'primary_color' => 'Terracotta',
                'primary_hex' => '#C9784F',
                'secondary_color' => 'Off-White Ivory',
                'secondary_hex' => '#F5F5F4',
                'sizes' => ['S', 'M', 'L', 'All Size'],
                'detail_alt' => 'Detail Pola Rajut Terbuka Rompi Terracotta',
                'detail_y_ratio' => 0.48,
            ],
            'ivory-cable-knit-sleeveless-top' => [
                'primary_color' => 'Off-White Ivory',
                'primary_hex' => '#EFECE7',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Anyaman Cable Knit & Potongan Tanpa Lengan',
                'detail_y_ratio' => 0.47,
            ],
            'indigo-crochet-knit-top' => [
                'primary_color' => 'Indigo Purple',
                'primary_hex' => '#5E5B8E',
                'secondary_color' => 'Earth Beige',
                'secondary_hex' => '#D6C7B2',
                'sizes' => ['S', 'M', 'L'],
                'detail_alt' => 'Detail Rajutan Crochet Indigo',
                'detail_y_ratio' => 0.47,
            ],
            'aurelia-ruffle-peplum-blouse' => [
                'primary_color' => 'Butter Yellow',
                'primary_hex' => '#E6D587',
                'secondary_color' => 'Terracotta',
                'secondary_hex' => '#C26D53',
                'sizes' => ['S', 'M', 'L'],
                'extra_gallery' => [
                    [
                        'url' => '/storage/products/aurelia-ruffle-peplum-blouse-terracotta.jpg',
                        'alt' => 'Varian Warna Terracotta',
                        'color' => 'Terracotta',
                    ],
                ],
                'detail_alt' => 'Detail Lipitan Ruffle & Siluet Peplum',
                'detail_y_ratio' => 0.47,
            ],
        ];
    }
}
