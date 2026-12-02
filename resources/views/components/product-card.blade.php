@props([
    'product',
    'badgeMode' => 'default',
    'defaultCategory' => 'Collection',
    'priceColor' => 'text-[#8B5E3C]',
    'showStock' => false,
])

@php
    $categoryLabel = __($product->category?->name ?? $defaultCategory);
    $avgRating = $product->average_rating;
    $reviewCount = $product->review_count;
    $filledStars = $reviewCount > 0 ? (int) round($avgRating) : 0;
    $ratingLabel = $reviewCount > 0
        ? __('Rating :rating dari 5 (:count ulasan)', ['rating' => number_format($avgRating, 1), 'count' => $reviewCount])
        : __('Belum ada ulasan');
    $defaultVariant = $product->relationLoaded('variants')
        ? ($product->variants->firstWhere('stock', '>', 0) ?? $product->variants->first())
        : null;
    $cartPayload = [
        'id' => $product->id,
        'variant_id' => $defaultVariant?->id,
        'name' => $product->name,
        'price' => (float) $product->price,
        'formatted_price' => $product->formatted_price,
        'image' => $product->image,
        'category' => $categoryLabel,
        'size' => $defaultVariant?->size ?? 'All Size',
        'color' => $defaultVariant?->color ?? 'Default',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'group bg-white rounded-xl border border-stone-200/70 hover:border-stone-400/80 overflow-hidden flex flex-col transition-all duration-300 hover:shadow-sm']) }}>
    <!-- Product Image Container -->
    <div class="relative aspect-[4/5] bg-stone-100 overflow-hidden">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->image ?? asset('storage/products/aurelia-ruffle-peplum-blouse.jpg') }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out">
        </a>

        <!-- Top-Left Badge -->
        @if ($badgeMode === 'new-arrival')
            <div class="absolute top-2 left-2 flex flex-col gap-1 pointer-events-none">
                <span class="px-2 py-0.5 bg-[#D8A7A0] text-stone-900 text-[10px] font-bold uppercase rounded shadow-xs tracking-wider">
                    NEW IN
                </span>
            </div>
        @elseif ($badgeMode === 'sale')
            <div class="absolute top-2 left-2 pointer-events-none">
                @if ($product->is_on_sale)
                    <span class="px-2 py-0.5 bg-[#7F1D1D] text-white text-[10px] font-bold uppercase rounded shadow-xs tracking-wider">
                        -{{ $product->discount_percentage }}% OFF
                    </span>
                @else
                    <span class="px-2 py-0.5 bg-[#7F1D1D] text-white text-[10px] font-bold uppercase rounded shadow-xs tracking-wider">
                        {{ __('Sale') }}
                    </span>
                @endif
            </div>
        @elseif ($badgeMode === 'sale-only')
            @if ($product->is_on_sale)
                <div class="absolute top-2 left-2 pointer-events-none">
                    <span class="px-2 py-0.5 bg-[#7F1D1D] text-white text-[10px] font-bold uppercase rounded shadow-xs tracking-wider">
                        -{{ $product->discount_percentage }}%
                    </span>
                </div>
            @endif
        @else
            <div class="absolute top-2 left-2 flex flex-col gap-1 pointer-events-none">
                @if ($product->is_on_sale)
                    <span class="px-2 py-0.5 bg-[#7F1D1D] text-white text-[10px] font-bold uppercase rounded shadow-xs tracking-wider">
                        -{{ $product->discount_percentage }}%
                    </span>
                @elseif ($product->tag)
                    <span class="px-2 py-0.5 bg-[#8B5E3C]/85 text-white text-[10px] font-semibold rounded backdrop-blur-xs shadow-xs">
                        {{ __($product->tag) }}
                    </span>
                @endif
            </div>
        @endif

        <!-- Wishlist Heart Button -->
        <button type="button"
                data-wishlist-btn
                data-product-id="{{ $product->id }}"
                data-active-classes="bg-red-600 hover:bg-red-700 text-white opacity-100"
                data-inactive-classes="bg-white/90 hover:bg-white text-stone-600 hover:text-red-600 opacity-85 sm:opacity-0 group-hover:opacity-100"
                data-add-title="{{ __('Tambah ke Wishlist') }}"
                data-remove-title="{{ __('Hapus dari Wishlist') }}"
                data-add-label="{{ __('Tambah :name ke Wishlist', ['name' => $product->name]) }}"
                data-remove-label="{{ __('Hapus :name dari Wishlist', ['name' => $product->name]) }}"
                aria-pressed="false"
                onclick="YMW.toggleWishlist({{ Illuminate\Support\Js::from($cartPayload) }}, false)"
                class="card-icon-btn absolute top-2 right-2 w-7 h-7 bg-white/90 hover:bg-white text-stone-600 hover:text-red-600 rounded-full flex items-center justify-center transition-all duration-200 opacity-85 sm:opacity-0 group-hover:opacity-100 focus-visible:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C] shadow-2xs cursor-pointer z-10"
                aria-label="{{ __('Tambah :name ke Wishlist', ['name' => $product->name]) }}"
                title="{{ __('Tambah ke Wishlist') }}">
            <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>
    </div>

    <!-- Product Metadata & Actions -->
    <div class="p-3 sm:p-3.5 flex flex-col grow justify-between gap-2">
        <div>
            <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider block">
                {{ $categoryLabel }}
            </span>
            <h3 class="text-xs font-semibold text-stone-900 group-hover:text-[#8B5E3C] transition-colors duration-200 line-clamp-2 leading-snug mt-0.5">
                <a href="{{ route('product.show', $product->slug) }}">
                    {{ $product->name }}
                </a>
            </h3>
        </div>

        <div class="flex flex-col gap-2 mt-auto">
            <!-- Price & Direct Brown Cart Icon Button -->
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0 flex flex-col">
                    <span class="text-xs sm:text-sm font-bold {{ $priceColor }}">
                        {{ $product->formatted_price }}
                    </span>
                    @if ($product->is_on_sale && $product->formatted_original_price)
                        <span class="text-[10px] text-stone-400 line-through">
                            {{ $product->formatted_original_price }}
                        </span>
                    @endif
                </div>

                <button type="button"
                        data-cart-btn
                        data-product-id="{{ $product->id }}"
                        onclick="YMW.addToCart({{ Illuminate\Support\Js::from($cartPayload) }}, false)"
                        class="card-icon-btn relative shrink-0 w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-[#8B5E3C] hover:bg-[#7A5235] active:scale-95 text-white flex items-center justify-center transition-all shadow-xs cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C]"
                        aria-label="{{ __('Tambah :name ke Keranjang', ['name' => $product->name]) }}"
                        title="{{ __('Tambah ke Keranjang') }}">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </button>
            </div>

            <!-- User Review Stars -->
            <div class="flex items-center justify-between gap-1.5 pt-1.5 border-t border-stone-100 text-[10px] text-stone-500">
                <div class="flex items-center gap-1 min-w-0" title="{{ $ratingLabel }}">
                    <span class="inline-flex items-center gap-0.5 shrink-0" role="img" aria-label="{{ $ratingLabel }}">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-3 h-3 {{ $i <= $filledStars ? 'text-amber-400' : 'text-stone-300' }}" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </span>
                    @if ($reviewCount > 0)
                        <span class="font-semibold text-stone-700">{{ number_format($avgRating, 1) }}</span>
                        <span class="text-stone-400">({{ $reviewCount }})</span>
                    @else
                        <span class="text-stone-400">0.0 (0)</span>
                    @endif
                </div>

                @if ($showStock)
                    <span class="text-[10px] text-stone-400 shrink-0 hidden sm:inline">{{ __('Tersedia') }} {{ $product->stock }}</span>
                @endif
            </div>
        </div>
    </div>
</div>
