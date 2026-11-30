<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    /** @var array<string, string> */
    private const COLOR_HEX_MAP = [
        'earth beige' => '#D6C7B2',
        'warm brown' => '#8B5E3C',
        'onyx black' => '#1C1917',
        'off-white ivory' => '#F5F5F4',
        'ivory' => '#F5F5F4',
        'sage green' => '#8FA38B',
        'hijau sage' => '#8FA38B',
        'emerald' => '#047857',
        'olive' => '#556B2F',
        'hijau zaitun' => '#556B2F',
        'terracotta' => '#C26D53',
        'terakota' => '#C26D53',
        'mustard' => '#D4A84F',
        'crimson' => '#991B1B',
        'slate blue' => '#64748B',
        'biru slate' => '#64748B',
        'pastel mint' => '#A7F3D0',
        'hijau mint' => '#A7F3D0',
        'butter yellow' => '#FDE68A',
        'kuning mentega' => '#FDE68A',
        'white' => '#FFFFFF',
        'putih' => '#FFFFFF',
        'black' => '#1C1917',
        'hitam' => '#1C1917',
        'cream' => '#F3EDE2',
        'krem' => '#F3EDE2',
        'navy' => '#1E3A5F',
        'pink pastel' => '#FBCFE8',
        'toska' => '#5EEAD4',
    ];

    protected $fillable = [
        'product_id',
        'color',
        'color_hex',
        'size',
        'stock',
        'sku',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Resolve color hex code for swatch rendering with sensible fallback for named colors.
     */
    public function getResolvedColorHexAttribute(): string
    {
        if (! empty($this->color_hex)) {
            return $this->color_hex;
        }

        return self::resolveColorHex($this->color);
    }

    public static function resolveColorHex(string $colorName, ?string $explicitHex = null): string
    {
        $trimmedHex = trim((string) $explicitHex);
        if ($trimmedHex !== '' && preg_match('/^#[0-9A-Fa-f]{3,8}$/', $trimmedHex) === 1) {
            return $trimmedHex;
        }

        $normalized = strtolower(trim($colorName));

        return self::COLOR_HEX_MAP[$normalized] ?? '#A8A29E';
    }
}
