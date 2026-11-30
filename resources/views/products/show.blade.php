@extends('layouts.app')

@section('title', $product->name . ' - YMW Wardrobe')

@section('content')
    @php
        $fallbackImage = asset('storage/products/aurelia-ruffle-peplum-blouse.jpg');
        $galleryImages = $product->gallery_images;
        if (empty($galleryImages)) {
            $galleryImages = [['id' => null, 'url' => $fallbackImage, 'alt' => $product->name, 'is_primary' => true]];
        }
        $mainImageUrl = $galleryImages[0]['url'];

        $variants = $product->variants;
        $hasDynamicVariants = $variants->isNotEmpty();

        if ($hasDynamicVariants) {
            $defaultVariant = $variants->firstWhere('stock', '>', 0) ?? $variants->first();
            $initialColor = $defaultVariant->color;
            $initialSize = $defaultVariant->size;
            $initialStock = (int) $defaultVariant->stock;
            $initialVariantId = $defaultVariant->id;
            $colorOptions = $variants->unique('color')->map(fn ($v) => [
                'name' => $v->color,
                'hex' => $v->resolved_color_hex,
            ])->values();
            $sizeOptions = $variants->pluck('size')->unique()->values();
            $variantsJson = $variants->map(fn ($v) => [
                'id' => $v->id,
                'color' => $v->color,
                'size' => $v->size,
                'stock' => (int) $v->stock,
            ])->values();
        } else {
            $initialColor = 'Earth Beige';
            $initialSize = 'S';
            $initialStock = (int) ($product->stock ?? 0);
            $initialVariantId = null;
            $colorOptions = collect([
                ['name' => 'Earth Beige', 'hex' => '#D6C7B2'],
                ['name' => 'Warm Brown', 'hex' => '#8B5E3C'],
                ['name' => 'Onyx Black', 'hex' => '#1C1917'],
                ['name' => 'Off-White Ivory', 'hex' => '#F5F5F4'],
            ]);
            $sizeOptions = collect(['S', 'M', 'L', 'XL', 'All Size']);
            $variantsJson = collect();
        }

        $sizeGuideType = $product->size_guide_type;
    @endphp

    <!-- 1. Breadcrumbs -->
    <nav class="bg-[#FAF8F5] border-b border-stone-200 py-3.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ol class="flex items-center space-x-2 text-xs text-stone-500 truncate">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">{{ __('Beranda') }}</a>
                </li>
                <li><span class="text-stone-300">/</span></li>
                <li>
                    <a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors">Shop</a>
                </li>
                @if ($product->category)
                    <li><span class="text-stone-300">/</span></li>
                    <li>
                        <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-stone-900 transition-colors">
                            {{ __($product->category->name) }}
                        </a>
                    </li>
                @endif
                <li><span class="text-stone-300">/</span></li>
                <li class="font-medium text-stone-900 truncate">{{ $product->name }}</li>
            </ol>
        </div>
    </nav>

    <!-- 2. Main Product Container -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- LEFT: Product Media & Thumbnails (5/12 cols) -->
            <div class="lg:col-span-6 space-y-4">
                <!-- Main Featured Image -->
                <div class="relative aspect-[4/5] bg-stone-100 rounded-2xl overflow-hidden border border-stone-200 shadow-sm group">
                    <img id="main-product-image" 
                         src="{{ $mainImageUrl }}" 
                         alt="{{ $product->name }}" 
                         fetchpriority="high"
                         class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">

                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex flex-col space-y-1.5">
                        @if ($product->is_on_sale)
                            <span class="px-2.5 py-1 bg-[#7F1D1D] text-white text-[11px] font-extrabold uppercase rounded shadow-xs tracking-wider">
                                {{ __('HEMAT') }} {{ $product->discount_percentage }}%
                            </span>
                        @endif
                        @if ($product->tag)
                            <span class="px-2.5 py-1 bg-[#1C1917]/90 text-white text-[11px] font-semibold rounded backdrop-blur-xs shadow-xs">
                                {{ $product->tag }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Thumbnail Gallery -->
                <div class="grid grid-cols-4 gap-3" role="group" aria-label="{{ __('Galeri Foto Produk') }}">
                    @foreach ($galleryImages as $idx => $galleryItem)
                        <button type="button"
                                onclick="changeProductImage(this, this.dataset.src)"
                                data-src="{{ $galleryItem['url'] }}"
                                data-color="{{ $galleryItem['color'] ?? '' }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="{{ __('Lihat foto :index dari :total', ['index' => $idx + 1, 'total' => count($galleryImages)]) }}"
                                class="thumb-btn aspect-[4/5] rounded-lg overflow-hidden p-0.5 bg-stone-100 transition-transform active:scale-95 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C] {{ $loop->first ? 'border-2 border-[#8B5E3C]' : 'border border-stone-200 hover:border-stone-400' }}">
                            <img src="{{ $galleryItem['url'] }}"
                                 alt="{{ $galleryItem['alt'] }}"
                                 class="w-full h-full object-cover rounded">
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT: Product Details & Purchase Form (7/12 cols) -->
            <div class="lg:col-span-6 space-y-6">
                <!-- Header Info -->
                <div class="space-y-2 border-b border-stone-200 pb-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-widest font-bold text-[#8B5E3C]">
                            {{ $product->category->name ?? 'Koleksi YMW' }}
                        </span>
                    </div>

                    <h1 class="font-serif-brand text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 leading-snug">
                        {{ $product->name }}
                    </h1>

                    <!-- Rating & Reviews & Sold Counter -->
                    <div class="flex items-center space-x-3 text-xs pt-1">
                        <div class="flex items-center text-amber-500 space-x-1">
                            <span>@for ($i = 1; $i <= 5; $i++){{ $i <= round($averageRating) ? '★' : '☆' }}@endfor</span>
                            <span class="font-bold text-stone-800 ml-1">{{ number_format($averageRating, 1) }}</span>
                        </div>
                        <span class="text-stone-300">|</span>
                        <a href="#ulasan-pembeli" class="text-stone-500 underline cursor-pointer hover:text-stone-800">{{ $reviewCount }} Ulasan Pembeli</a>
                        <span class="text-stone-300">|</span>
                        <span class="text-stone-500">120+ Terjual</span>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="bg-[#FAF8F5] p-4 rounded-xl border border-stone-200/80 flex items-baseline space-x-3">
                    <span class="font-serif-brand text-3xl font-bold text-[#8B5E3C]">
                        {{ $product->formatted_price }}
                    </span>
                    @if ($product->is_on_sale)
                        <span class="text-base text-stone-400 line-through">
                            {{ $product->formatted_original_price }}
                        </span>
                        <span class="px-2 py-0.5 bg-[#7F1D1D] text-white text-xs font-bold rounded">
                            Hemat {{ $product->discount_percentage }}%
                        </span>
                    @endif
                </div>

                <!-- Short Description -->
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed whitespace-pre-line">
                    {{ $product->description ?? 'Busana elegan dengan potongan presisi dan serat kain alami pilihan untuk memberikan kenyamanan sejuk dan tampilan abadi.' }}
                </p>

                <!-- Color Selection -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-stone-800">{{ __('Pilih Warna:') }}</span>
                        <span id="selected-color-label" class="text-stone-600 font-semibold">{{ $initialColor }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3" role="group" aria-label="{{ __('Pilih Warna') }}">
                        @foreach ($colorOptions as $colorOpt)
                            @php $isSelectedColor = $colorOpt['name'] === $initialColor; @endphp
                            <button type="button"
                                    onclick="selectColor(this, {{ Illuminate\Support\Js::from($colorOpt['name']) }})"
                                    data-color="{{ $colorOpt['name'] }}"
                                    aria-label="{{ __('Pilih warna :color', ['color' => $colorOpt['name']]) }}"
                                    aria-pressed="{{ $isSelectedColor ? 'true' : 'false' }}"
                                    style="background-color: {{ $colorOpt['hex'] }};"
                                    class="color-dot w-8 h-8 rounded-full shadow-xs transition-all cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C] {{ $isSelectedColor ? 'border-2 border-stone-900 ring-2 ring-stone-400/40' : 'border border-stone-300 hover:scale-105' }}"></button>
                        @endforeach
                    </div>
                </div>

                <!-- Size Selection & Size Guide -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-stone-800">{{ __('Pilih Ukuran:') }}</span>
                        <button type="button"
                                id="size-guide-toggle-btn"
                                onclick="toggleSizeGuide()"
                                aria-expanded="false"
                                aria-controls="size-guide-modal"
                                class="text-[#8B5E3C] hover:underline font-medium inline-flex items-center space-x-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ __('Panduan Ukuran') }}</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-5 gap-2" id="size-selector-grid" role="group" aria-label="{{ __('Pilih Ukuran') }}">
                        @foreach ($sizeOptions as $size)
                            @php
                                $isSelectedSize = $size === $initialSize;
                                $variantForInitialColor = $hasDynamicVariants
                                    ? $variants->first(fn ($v) => $v->color === $initialColor && $v->size === $size)
                                    : null;
                                $isSizeUnavailable = $hasDynamicVariants && (! $variantForInitialColor || $variantForInitialColor->stock <= 0);
                            @endphp
                            <button type="button"
                                    onclick="selectSize(this, {{ Illuminate\Support\Js::from($size) }})"
                                    data-size="{{ $size }}"
                                    aria-pressed="{{ $isSelectedSize ? 'true' : 'false' }}"
                                    @if ($isSizeUnavailable) aria-disabled="true" @endif
                                    class="size-pill py-2.5 px-2 min-h-11 text-xs font-semibold rounded-lg border transition-all cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C] {{ $isSelectedSize ? 'border-stone-900 bg-stone-900 text-white shadow-xs' : ($isSizeUnavailable ? 'border-stone-200 bg-stone-50 text-stone-400 line-through' : 'border-stone-200 bg-white text-stone-700 hover:border-stone-400') }}">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Category-Aware Size Guide Dropdown Panel -->
                    <div id="size-guide-modal" class="hidden p-4 bg-stone-50 rounded-xl border border-stone-200 text-xs space-y-2 mt-2">
                        @if ($sizeGuideType === 'bottoms')
                            <h4 class="font-bold text-stone-900">{{ __('Panduan Ukuran Celana & Bawahan (cm)') }}</h4>
                            <div tabindex="0" role="region" aria-label="{{ __('Panduan Ukuran Celana & Bawahan') }}" class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-[11px]">
                                    <thead>
                                        <tr class="border-b border-stone-200 text-stone-500">
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Ukuran') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Lingkar Pinggang') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Lingkar Pinggul') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Panjang Celana') }}</th>
                                            <th scope="col" class="py-1.5 font-medium">{{ __('Lingkar Paha') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 text-stone-700">
                                        <tr><td class="py-1.5 pr-3 font-semibold">S (27-28)</td><td class="pr-3">64 – 72 cm</td><td class="pr-3">92 cm</td><td class="pr-3">96 cm</td><td>56 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">M (29-30)</td><td class="pr-3">68 – 78 cm</td><td class="pr-3">96 cm</td><td class="pr-3">98 cm</td><td>60 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">L (31-32)</td><td class="pr-3">74 – 84 cm</td><td class="pr-3">102 cm</td><td class="pr-3">100 cm</td><td>64 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">XL (33-34)</td><td class="pr-3">80 – 90 cm</td><td class="pr-3">108 cm</td><td class="pr-3">101 cm</td><td>68 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">All Size</td><td class="pr-3">68 – 86 cm</td><td class="pr-3">98 cm</td><td class="pr-3">98 cm</td><td>62 cm</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($sizeGuideType === 'dress')
                            <h4 class="font-bold text-stone-900">{{ __('Panduan Ukuran Dress & Terusan (cm)') }}</h4>
                            <div tabindex="0" role="region" aria-label="{{ __('Panduan Ukuran Dress & Terusan') }}" class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-[11px]">
                                    <thead>
                                        <tr class="border-b border-stone-200 text-stone-500">
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Ukuran') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Lingkar Dada') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Lingkar Pinggang') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Panjang Dress') }}</th>
                                            <th scope="col" class="py-1.5 font-medium">{{ __('Lebar Bahu') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 text-stone-700">
                                        <tr><td class="py-1.5 pr-3 font-semibold">S</td><td class="pr-3">88 – 92 cm</td><td class="pr-3">70 – 76 cm</td><td class="pr-3">95 cm</td><td>37 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">M</td><td class="pr-3">94 – 98 cm</td><td class="pr-3">76 – 82 cm</td><td class="pr-3">100 cm</td><td>39 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">L</td><td class="pr-3">100 – 106 cm</td><td class="pr-3">82 – 88 cm</td><td class="pr-3">105 cm</td><td>41 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">XL</td><td class="pr-3">108 – 114 cm</td><td class="pr-3">90 – 96 cm</td><td class="pr-3">108 cm</td><td>43 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">All Size</td><td class="pr-3">96 – 110 cm</td><td class="pr-3">76 – 94 cm</td><td class="pr-3">105 cm</td><td>40 cm</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <h4 class="font-bold text-stone-900">{{ __('Panduan Ukuran Atasan & Outerwear (cm)') }}</h4>
                            <div tabindex="0" role="region" aria-label="{{ __('Panduan Ukuran Atasan & Outerwear') }}" class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-[11px]">
                                    <thead>
                                        <tr class="border-b border-stone-200 text-stone-500">
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Ukuran') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Lingkar Dada') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Panjang Baju') }}</th>
                                            <th scope="col" class="py-1.5 pr-3 font-medium">{{ __('Panjang Lengan') }}</th>
                                            <th scope="col" class="py-1.5 font-medium">{{ __('Lebar Bahu') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 text-stone-700">
                                        <tr><td class="py-1.5 pr-3 font-semibold">S</td><td class="pr-3">88 – 92 cm</td><td class="pr-3">62 cm</td><td class="pr-3">54 cm</td><td>38 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">M</td><td class="pr-3">94 – 98 cm</td><td class="pr-3">64 cm</td><td class="pr-3">55 cm</td><td>40 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">L</td><td class="pr-3">100 – 106 cm</td><td class="pr-3">66 cm</td><td class="pr-3">56 cm</td><td>42 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">XL</td><td class="pr-3">108 – 114 cm</td><td class="pr-3">68 cm</td><td class="pr-3">57 cm</td><td>44 cm</td></tr>
                                        <tr><td class="py-1.5 pr-3 font-semibold">All Size</td><td class="pr-3">96 – 110 cm</td><td class="pr-3">65 cm</td><td class="pr-3">55 cm</td><td>Drop Shoulder</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quantity & Stock Status -->
                <div class="space-y-2 pt-2">
                    <label for="product-qty-input" class="text-xs font-semibold text-stone-800 block">{{ __('Jumlah') }}:</label>
                    <div class="flex items-center space-x-4">
                        <div class="inline-flex items-center border border-stone-300 rounded-lg bg-white shadow-2xs">
                            <button type="button" onclick="adjustQty(-1)" class="px-3 py-2 text-stone-600 hover:text-stone-900 font-bold cursor-pointer" aria-label="{{ __('Kurangi jumlah') }}">&minus;</button>
                            <input type="number" id="product-qty-input" value="{{ $initialStock > 0 ? 1 : 0 }}" min="1" max="{{ $initialStock }}" 
                                   class="w-12 text-center text-xs font-semibold bg-transparent border-0 focus:outline-none" readonly>
                            <button type="button" onclick="adjustQty(1)" class="px-3 py-2 text-stone-600 hover:text-stone-900 font-bold cursor-pointer" aria-label="{{ __('Tambah jumlah') }}">&plus;</button>
                        </div>
                        <span class="text-xs text-stone-500" aria-live="polite">
                            {{ __('Stok tersisa:') }} 
                            <strong id="variant-stock-display" class="font-semibold {{ $initialStock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $initialStock > 0 ? $initialStock . ' ' . __('buah') : __('Stok Habis') }}
                            </strong>
                        </span>
                    </div>
                </div>

                <!-- Action Buttons: Cart Icon + Checkout + Wishlist in one row -->
                <div class="pt-4">
                    <div class="flex items-center space-x-3">
                        <!-- Add to Cart (Icon Only) -->
                        <button type="button" id="btn-add-to-cart" onclick="handleAddToCart()" 
                                class="w-12 h-12 rounded-xl bg-[#8B5E3C] text-white hover:bg-[#7A5235] flex items-center justify-center transition-all active:scale-[0.98] shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                title="{{ __('Tambah ke Keranjang') }}"
                                aria-label="{{ __('Tambah ke Keranjang') }}">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </button>

                        <!-- Checkout Button -->
                        <button type="button" id="btn-buy-now" onclick="handleCheckout()" 
                                class="flex-1 py-3.5 bg-[#8B5E3C] text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#7A5235] transition-all active:scale-[0.98] shadow-md text-center flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            <span>{{ __('Checkout') }}</span>
                            <span>&rarr;</span>
                        </button>

                        <!-- Wishlist Toggle -->
                        <button type="button" onclick="handleWishlistToggle()" 
                                class="w-12 h-12 rounded-xl border border-stone-300 hover:border-[#8B5E3C] flex items-center justify-center text-stone-600 hover:text-red-600 transition-colors shadow-2xs cursor-pointer"
                                title="{{ __('Tambah ke Wishlist') }}"
                                aria-label="{{ __('Tambah ke Wishlist') }}">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Clean Product Details / Specifications -->
                <div class="pt-6 border-t border-stone-200 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-900">{{ __('Detail & Material') }}</h3>
                    <div class="bg-white rounded-xl p-4 border border-stone-200 divide-y divide-stone-100 text-xs text-stone-600">
                        <div class="flex justify-between py-2">
                            <span class="text-stone-500">{{ __('Semua Kategori') }}</span>
                            <span class="font-medium text-stone-900">{{ __($product->category->name ?? 'Collection') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-stone-500">{{ __('Asal Barang') }}</span>
                            <span class="font-medium text-stone-900">Import Selection</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-stone-500">{{ __('Kondisi') }}</span>
                            <span class="font-medium text-stone-900">{{ __('100% Baru (Brand New)') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-stone-500">{{ __('Perawatan') }}</span>
                            <span class="font-medium text-stone-900">{{ __('Cuci dengan deterjen lembut, jemur di tempat teduh') }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Ulasan Pembeli -->
    <section id="ulasan-pembeli" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
        <div class="bg-white rounded-2xl border border-stone-200/80 shadow-xs overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-5 border-b border-stone-100 flex items-center justify-between">
                <div>
                    <h2 class="font-serif-brand text-xl sm:text-2xl font-bold text-stone-900">{{ __('Ulasan Pembeli') }}</h2>
                    <div class="flex items-center space-x-2 mt-1">
                        <div class="flex items-center text-amber-500 text-sm">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= round($averageRating) ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-stone-800">{{ number_format($averageRating, 1) }}</span>
                        <span class="text-xs text-stone-400">({{ $reviewCount }} {{ __('ulasan') }})</span>
                    </div>
                </div>
            </div>

            <!-- Form Tulis Ulasan (hanya muncul jika punya order completed yang belum di-review) -->
            @auth
                @if ($reviewableOrders->isNotEmpty())
                    <div class="px-6 py-5 border-b border-stone-100 bg-[#FAF8F5]">
                        <h3 class="text-sm font-bold text-stone-900 mb-3">{{ __('Tulis Ulasan') }}</h3>

                        @if (session('success'))
                            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 rounded-xl">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-xs text-red-700 rounded-xl">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('review.store', $product) }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Pilih Order -->
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Pesanan yang ingin di-review *') }}</label>
                                <select name="order_id" required
                                        class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C] transition-colors">
                                    @foreach ($reviewableOrders as $order)
                                        <option value="{{ $order->id }}">
                                            {{ $order->order_number }} — {{ $order->created_at->translatedFormat('d M Y') }} ({{ $order->formatted_total }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Rating Bintang -->
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Rating *') }}</label>
                                <div class="flex items-center space-x-1" id="star-rating-input">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" onclick="setRating({{ $i }})"
                                                class="star-btn text-2xl transition-colors {{ $i <= 5 ? 'text-amber-400' : 'text-stone-300' }} hover:text-amber-400 cursor-pointer">
                                            ★
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="review-rating-value" value="5">
                            </div>

                            <!-- Komentar -->
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Komentar (Opsional)') }}</label>
                                <textarea name="comment" rows="3" maxlength="1000"
                                          placeholder="{{ __('Bagikan pengalamanmu menggunakan produk ini...') }}"
                                          class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C] transition-colors resize-none"></textarea>
                            </div>

                            <button type="submit"
                                    class="px-6 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-xl hover:bg-[#7A5235] transition-all active:scale-[0.98] shadow-sm">
                                {{ __('Kirim Ulasan') }}
                            </button>
                        </form>
                    </div>
                @endif
            @endauth

            <!-- Daftar Ulasan -->
            <div class="divide-y divide-stone-100">
                @forelse ($reviews as $review)
                    <div class="px-6 py-4">
                        <div class="flex items-start space-x-3">
                            <!-- Avatar Pengulas -->
                            @if ($review->user?->avatar_url)
                                <img src="{{ $review->user->avatar_url }}"
                                     alt="{{ $review->user->name }}"
                                     class="w-9 h-9 rounded-full object-cover border border-stone-200 flex-shrink-0 shadow-2xs">
                            @else
                                <div class="w-9 h-9 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(mb_substr($review->user?->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-grow min-w-0">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-stone-900">{{ $review->user->name }}</span>
                                    <span class="text-[11px] text-stone-400">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex items-center text-amber-500 text-xs mt-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                @if ($review->comment)
                                    <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">{{ $review->comment }}</p>
                                @endif
                                @if ($review->admin_reply)
                                    <div class="mt-3 p-3 rounded-xl bg-[#FAF8F5] border border-stone-200/80">
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <span class="text-[11px] font-bold text-[#8B5E3C]">{{ __('Balasan Toko') }}</span>
                                            @if ($review->replied_at)
                                                <span class="text-[10px] text-stone-400">{{ $review->replied_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-stone-600 leading-relaxed">{{ $review->admin_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center">
                        <p class="text-xs text-stone-400">{{ __('Belum ada ulasan untuk produk ini. Jadilah yang pertama!') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. Produk Terkait -->
    @if ($relatedProducts->isNotEmpty())
        <section class="bg-[#FAF8F5] border-t border-stone-200 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">REKOMENDASI</span>
                        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                            Produk Terkait Pilihan
                        </h2>
                    </div>
                    <a href="{{ route('shop', ['category' => $product->category->slug ?? '']) }}" 
                       class="text-xs font-semibold text-[#8B5E3C] hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($relatedProducts as $rel)
                        <x-product-card :product="$rel" badge-mode="sale-only" default-category="Koleksi" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection

@push('scripts')
<script>
    const hasDynamicVariants = {{ $hasDynamicVariants ? 'true' : 'false' }};
    const variantsData = {{ Illuminate\Support\Js::from($variantsJson) }};
    const fallbackProductStock = {{ (int) ($product->stock ?? 0) }};

    let currentColor = {{ Illuminate\Support\Js::from($initialColor) }};
    let currentSize = {{ Illuminate\Support\Js::from($initialSize) }};
    let currentVariantId = {{ $initialVariantId ?? 'null' }};
    let currentStock = {{ $initialStock }};

    function changeProductImage(btn, src) {
        const img = document.getElementById('main-product-image');
        if (img) img.src = src;

        document.querySelectorAll('.thumb-btn').forEach(thumb => {
            thumb.classList.remove('border-[#8B5E3C]', 'border-2');
            thumb.classList.add('border', 'border-stone-200');
            thumb.setAttribute('aria-pressed', 'false');
        });
        if (btn) {
            btn.classList.remove('border', 'border-stone-200');
            btn.classList.add('border-[#8B5E3C]', 'border-2');
            btn.setAttribute('aria-pressed', 'true');
        }
    }

    function findVariant(color, size) {
        if (!hasDynamicVariants) return null;
        return variantsData.find(v => v.color === color && v.size === size) || null;
    }

    function syncVariantState() {
        const stockEl = document.getElementById('variant-stock-display');
        const qtyInput = document.getElementById('product-qty-input');
        const addBtn = document.getElementById('btn-add-to-cart');
        const buyBtn = document.getElementById('btn-buy-now');

        if (hasDynamicVariants) {
            let matched = findVariant(currentColor, currentSize);
            if (!matched || matched.stock <= 0) {
                const availableForColor = variantsData.find(v => v.color === currentColor && v.stock > 0)
                    || variantsData.find(v => v.color === currentColor);
                if (availableForColor) {
                    matched = availableForColor;
                    currentSize = matched.size;
                }
            }
            currentVariantId = matched ? matched.id : null;
            currentStock = matched ? Number(matched.stock) : 0;

            document.querySelectorAll('.size-pill').forEach(pill => {
                const sizeVal = pill.dataset.size;
                const variantForPill = findVariant(currentColor, sizeVal);
                const available = variantForPill && variantForPill.stock > 0;
                const isSelected = sizeVal === currentSize;

                pill.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                if (available) {
                    pill.removeAttribute('aria-disabled');
                } else {
                    pill.setAttribute('aria-disabled', 'true');
                }

                pill.classList.remove(
                    'border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs',
                    'border-stone-200', 'bg-white', 'text-stone-700', 'bg-stone-50', 'text-stone-400', 'line-through'
                );

                if (isSelected) {
                    pill.classList.add('border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs');
                } else if (!available) {
                    pill.classList.add('border-stone-200', 'bg-stone-50', 'text-stone-400', 'line-through');
                } else {
                    pill.classList.add('border-stone-200', 'bg-white', 'text-stone-700');
                }
            });
        } else {
            currentVariantId = null;
            currentStock = fallbackProductStock;
        }

        if (stockEl) {
            if (currentStock > 0) {
                stockEl.textContent = `${currentStock} {{ __('buah') }}`;
                stockEl.className = 'font-semibold text-emerald-700';
            } else {
                stockEl.textContent = '{{ __('Stok Habis') }}';
                stockEl.className = 'font-semibold text-rose-600';
            }
        }

        if (qtyInput) {
            qtyInput.setAttribute('max', currentStock);
            let currentQty = parseInt(qtyInput.value) || 1;
            if (currentStock <= 0) {
                qtyInput.value = 0;
            } else if (currentQty < 1) {
                qtyInput.value = 1;
            } else if (currentQty > currentStock) {
                qtyInput.value = currentStock;
            }
        }

        if (addBtn) addBtn.disabled = currentStock <= 0;
        if (buyBtn) buyBtn.disabled = currentStock <= 0;
    }

    function selectColor(btn, colorName) {
        currentColor = colorName;
        const label = document.getElementById('selected-color-label');
        if (label) label.textContent = colorName;

        document.querySelectorAll('.color-dot').forEach(dot => {
            dot.classList.remove('ring-2', 'ring-stone-400/40', 'border-stone-900', 'border-2');
            dot.classList.add('border', 'border-stone-300');
            dot.setAttribute('aria-pressed', 'false');
        });
        btn.classList.remove('border', 'border-stone-300');
        btn.classList.add('border-2', 'border-stone-900', 'ring-2', 'ring-stone-400/40');
        btn.setAttribute('aria-pressed', 'true');

        // Switch main gallery photo if a thumbnail is mapped to this colorway
        const normalizedTarget = String(colorName || '').trim().toLowerCase();
        const matchingThumb = Array.from(document.querySelectorAll('.thumb-btn')).find(
            thumb => (thumb.dataset.color || '').trim().toLowerCase() === normalizedTarget
        );
        if (matchingThumb) {
            changeProductImage(matchingThumb, matchingThumb.dataset.src);
        }

        syncVariantState();
    }

    function selectSize(btn, size) {
        currentSize = size;
        if (!hasDynamicVariants) {
            document.querySelectorAll('.size-pill').forEach(pill => {
                pill.classList.remove('border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs');
                pill.classList.add('border-stone-200', 'bg-white', 'text-stone-700');
                pill.setAttribute('aria-pressed', 'false');
            });
            btn.classList.remove('border-stone-200', 'bg-white', 'text-stone-700');
            btn.classList.add('border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs');
            btn.setAttribute('aria-pressed', 'true');
            return;
        }
        const matched = findVariant(currentColor, size);
        if (matched) {
            currentVariantId = matched.id;
            currentStock = Number(matched.stock);
        } else {
            currentVariantId = null;
            currentStock = 0;
        }
        // Refresh pill styling & stock directly without overriding user's explicit size choice
        const stockEl = document.getElementById('variant-stock-display');
        const qtyInput = document.getElementById('product-qty-input');
        const addBtn = document.getElementById('btn-add-to-cart');
        const buyBtn = document.getElementById('btn-buy-now');

        document.querySelectorAll('.size-pill').forEach(pill => {
            const sizeVal = pill.dataset.size;
            const variantForPill = findVariant(currentColor, sizeVal);
            const available = variantForPill && variantForPill.stock > 0;
            const isSelected = sizeVal === currentSize;

            pill.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            pill.classList.remove(
                'border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs',
                'border-stone-200', 'bg-white', 'text-stone-700', 'bg-stone-50', 'text-stone-400', 'line-through'
            );
            if (isSelected) {
                pill.classList.add('border-stone-900', 'bg-stone-900', 'text-white', 'shadow-xs');
            } else if (!available) {
                pill.classList.add('border-stone-200', 'bg-stone-50', 'text-stone-400', 'line-through');
            } else {
                pill.classList.add('border-stone-200', 'bg-white', 'text-stone-700');
            }
        });

        if (stockEl) {
            if (currentStock > 0) {
                stockEl.textContent = `${currentStock} {{ __('buah') }}`;
                stockEl.className = 'font-semibold text-emerald-700';
            } else {
                stockEl.textContent = '{{ __('Stok Habis') }}';
                stockEl.className = 'font-semibold text-rose-600';
            }
        }
        if (qtyInput) {
            qtyInput.setAttribute('max', currentStock);
            qtyInput.value = currentStock > 0 ? Math.min(Math.max(1, parseInt(qtyInput.value) || 1), currentStock) : 0;
        }
        if (addBtn) addBtn.disabled = currentStock <= 0;
        if (buyBtn) buyBtn.disabled = currentStock <= 0;
    }

    function toggleSizeGuide() {
        const modal = document.getElementById('size-guide-modal');
        const toggleBtn = document.getElementById('size-guide-toggle-btn');
        if (modal) {
            const willOpen = modal.classList.contains('hidden');
            modal.classList.toggle('hidden');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        }
    }

    function adjustQty(delta) {
        const input = document.getElementById('product-qty-input');
        if (!input) return;
        const maxStock = parseInt(input.getAttribute('max')) || 0;
        if (maxStock <= 0) return;
        let val = (parseInt(input.value) || 1) + delta;
        if (val < 1) val = 1;
        if (val > maxStock) val = maxStock;
        input.value = val;
    }

    function getProductPayload() {
        const qty = parseInt(document.getElementById('product-qty-input').value) || 1;
        return {
            id: {{ $product->id }},
            variant_id: currentVariantId,
            name: {{ Illuminate\Support\Js::from($product->name) }},
            price: {{ (float) $product->price }},
            formatted_price: {{ Illuminate\Support\Js::from($product->formatted_price) }},
            image: {{ Illuminate\Support\Js::from($mainImageUrl) }},
            category: {{ Illuminate\Support\Js::from($product->category->name ?? 'Koleksi') }},
            size: currentSize,
            color: currentColor,
            max_stock: currentStock,
            qty: qty
        };
    }

    function handleAddToCart() {
        if (currentStock <= 0) {
            alert('{{ __('Maaf, stok varian ini sedang habis.') }}');
            return;
        }
        const payload = getProductPayload();
        window.YMW.addToCart(payload, false, payload.qty);
        window.YMW.openDrawer('cart');
    }

    function handleCheckout() {
        if (currentStock <= 0) {
            alert('{{ __('Maaf, stok varian ini sedang habis.') }}');
            return;
        }
        const payload = getProductPayload();
        window.YMW.buyNow(payload);
    }

    function handleWishlistToggle() {
        const payload = getProductPayload();
        window.YMW.toggleWishlist(payload, true);
    }

    function setRating(value) {
        document.getElementById('review-rating-value').value = value;
        document.querySelectorAll('.star-btn').forEach((btn, index) => {
            btn.classList.toggle('text-amber-400', index < value);
            btn.classList.toggle('text-stone-300', index >= value);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        syncVariantState();
    });
</script>
@endpush
