<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\ProductVariantGeneratorService;
use Illuminate\Console\Command;

class GenerateProductVariants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:generate-variants
                            {--product= : Target a specific product ID or slug}
                            {--force : Regenerate variants and gallery records even when already present}
                            {--skip-images : Skip writing detail JPEG crops to disk}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate photo-matched product color variants, sizes, and gallery detail photos';

    /**
     * Execute the console command.
     */
    public function handle(ProductVariantGeneratorService $generator): int
    {
        $query = Product::query()->with('category')->orderBy('id');
        $target = $this->option('product');

        if (is_string($target) && $target !== '') {
            $query->where(function ($subQuery) use ($target): void {
                if (ctype_digit($target)) {
                    $subQuery->where('id', (int) $target)->orWhere('slug', $target);
                } else {
                    $subQuery->where('slug', $target);
                }
            });
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            $this->warn('No matching products found.');

            return is_string($target) && $target !== '' ? self::FAILURE : self::SUCCESS;
        }

        $force = (bool) $this->option('force');
        $generateFiles = ! (bool) $this->option('skip-images');
        $rows = [];

        foreach ($products as $product) {
            $result = $generator->generateForProduct($product, force: $force, generateFiles: $generateFiles);

            $rows[] = [
                'id' => $product->id,
                'slug' => $product->slug,
                'color' => $result['primary_color'].' ('.$result['primary_hex'].')',
                'source' => $result['source'],
                'variants' => $result['skipped'] ? 'skipped' : (string) $result['variants_created'],
                'images' => $result['skipped'] ? 'skipped' : (string) $result['images_created'],
                'stock' => (string) $product->stock,
            ];
        }

        $this->table(['ID', 'Slug', 'Primary Color', 'Source', 'Variants', 'Images', 'Stock'], $rows);
        $this->info(sprintf('Processed %d product(s).', $products->count()));

        return self::SUCCESS;
    }
}
