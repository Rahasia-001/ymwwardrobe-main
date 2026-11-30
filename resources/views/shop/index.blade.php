@extends('layouts.app')

@section('title', 'Shop - YMW Wardrobe')

@section('content')

    <!-- Header Banner -->
    <section class="bg-[#FAF8F5] border-b border-stone-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="font-serif-brand text-3xl sm:text-4xl font-bold text-stone-900">
                        {{ __('Katalog Produk') }}
                    </h1>
                </div>
                <p class="text-xs text-stone-500 max-w-md">
                    {{ __('Explore All Pieces busana dan aksesori impor pilihan, dirancang untuk kenyamanan dan gaya sehari-hari.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content: Sidebar Filter (Left) + Products Area (Right) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8 items-start">

            <!-- LEFT SIDEBAR: Filters (mirip layout referensi) -->
            <aside class="w-full lg:w-64 flex-shrink-0 bg-white p-5 rounded-xl border border-stone-200/80 shadow-xs space-y-6">
                
                <!-- Pencarian -->
                <div class="mb-6">
                    <form action="{{ route('shop') }}" method="GET">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if (request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if (request('min_price'))
                            <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                        @endif
                        @if (request('max_price'))
                            <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                        @endif
                        @if (request('material'))
                            <input type="hidden" name="material" value="{{ request('material') }}">
                        @endif
                        
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari produk...') }}" 
                                   class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C] transition-colors">
                            <button type="submit" class="absolute top-1/2 -translate-y-1/2 left-0 w-9 flex items-center justify-center text-stone-400 hover:text-[#8B5E3C] focus:outline-none transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 1. Semua Kategori Header & List -->
                <div>
                    <div class="flex items-center space-x-2 text-stone-900 font-bold text-sm pb-3 border-b border-stone-200">
                        <svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <a href="{{ route('shop') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('Semua Kategori') }}</a>
                    </div>

                    <ul class="mt-3 space-y-2 text-xs">
                        @foreach ($categories as $cat)
                            @php
                                $isActive = request('category') === $cat->slug;
                            @endphp
                            <li>
                                <a href="{{ route('shop', array_merge(request()->query(), ['category' => $cat->slug, 'page' => 1])) }}" 
                                   class="flex items-center justify-between py-1 px-1.5 rounded transition-colors {{ $isActive ? 'text-[#8B5E3C] font-bold bg-amber-50/70' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                    <div class="flex items-center space-x-1.5 truncate">
                                        @if ($isActive)
                                            <span class="text-[#8B5E3C] text-[10px]">&blacktriangleright;</span>
                                        @endif
                                        <span>{{ __($cat->name) }}</span>
                                    </div>
                                    <span class="text-[10px] text-stone-400">({{ $cat->products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- 2. FILTER Title -->
                <div class="pt-2 border-t border-stone-200">
                    <div class="flex items-center space-x-2 text-stone-900 font-bold text-xs uppercase tracking-wider mb-4">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>{{ __('Filter Produk') }}</span>
                    </div>

                    <!-- Filter Rentang Harga (Batas Harga) -->
                    <div class="space-y-3 mb-6">
                        <span class="text-xs font-semibold text-stone-700 block">{{ __('Batas Harga (Rp)') }}</span>
                        <form action="{{ route('shop') }}" method="GET" class="space-y-2.5">
                            @if (request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if (request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif
                            @if (request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif

                            <div class="flex items-center space-x-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="MIN"
                                       class="w-1/2 px-2.5 py-1.5 text-xs bg-stone-50 border border-stone-300 rounded focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                                <span class="text-stone-400 text-xs">-</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="MAX"
                                       class="w-1/2 px-2.5 py-1.5 text-xs bg-stone-50 border border-stone-300 rounded focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                            </div>

                            <button type="submit" 
                                    class="w-full py-2 bg-[#8B5E3C] text-white text-xs font-semibold rounded hover:bg-[#724a2d] transition-colors shadow-xs">
                                {{ __('Terapkan') }}
                            </button>
                        </form>
                    </div>

                    <!-- Filter Bahan & Material -->
                    <div class="space-y-2 mb-6 pt-4 border-t border-stone-100">
                        <span class="text-xs font-semibold text-stone-700 block">{{ __('Bahan & Material') }}</span>
                        @php
                            $materials = [
                                'Katun' => 'katun',
                                'Wol Kasmir' => 'kasmir',
                                'Linen' => 'linen',
                                'Sutra & Voal' => 'voal'
                            ];
                        @endphp
                        <div class="space-y-1.5">
                            @foreach ($materials as $label => $val)
                                <a href="{{ route('shop', array_merge(request()->query(), ['material' => $val, 'page' => 1])) }}" 
                                   class="flex items-center space-x-2 text-xs py-1 text-stone-600 hover:text-stone-900 transition-colors">
                                    <input type="checkbox" {{ request('material') === $val ? 'checked' : '' }} 
                                           class="rounded border-stone-300 text-[#8B5E3C] focus:ring-0 pointer-events-none">
                                    <span>{{ __($label) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Reset Filter Button -->
                    @if (request()->hasAny(['category', 'min_price', 'max_price', 'q', 'material', 'tag']))
                        <div class="pt-2">
                            <a href="{{ route('shop') }}" 
                                class="block w-full text-center py-2 text-xs font-medium text-stone-600 hover:text-red-700 border border-dashed border-stone-300 hover:border-red-300 rounded transition-colors">
                                &times; {{ __('Hapus Semua Filter') }}
                            </a>
                        </div>
                    @endif
                </div>

            </aside>

            <!-- RIGHT AREA: Top Sorting Bar & Products Grid -->
            <div class="flex-grow w-full min-w-0">

                <!-- TOP SORTING BAR (Mirip referensi dengan Tab Populer, Terbaru, Terlaris, Harga, dan Paginasi Ringkas) -->
                <div class="bg-white p-3.5 rounded-xl border border-stone-200/80 shadow-xs mb-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <!-- Left: Sorting Tabs -->
                    <div class="flex items-center space-x-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
                        <span class="text-xs text-stone-500 font-medium mr-1 hidden md:inline">{{ __('Urutkan:') }}</span>

                        <!-- Tab Populer -->
                        <a href="{{ route('shop', array_merge(request()->query(), ['sort' => 'popular', 'page' => 1])) }}"
                           class="px-4 py-2 text-xs font-semibold rounded-md transition-colors whitespace-nowrap {{ $currentSort === 'popular' ? 'bg-[#8B5E3C] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                            {{ __('Populer') }}
                        </a>

                        <!-- Tab Terbaru -->
                        <a href="{{ route('shop', array_merge(request()->query(), ['sort' => 'latest', 'page' => 1])) }}"
                           class="px-4 py-2 text-xs font-semibold rounded-md transition-colors whitespace-nowrap {{ $currentSort === 'latest' ? 'bg-[#8B5E3C] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                            {{ __('Terbaru') }}
                        </a>

                        <!-- Tab Terlaris -->
                        <a href="{{ route('shop', array_merge(request()->query(), ['sort' => 'bestseller', 'page' => 1])) }}"
                           class="px-4 py-2 text-xs font-semibold rounded-md transition-colors whitespace-nowrap {{ $currentSort === 'bestseller' ? 'bg-[#8B5E3C] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                            {{ __('Terlaris') }}
                        </a>

                        <!-- Dropdown Harga -->
                        <form action="{{ route('shop') }}" method="GET" class="inline-block">
                            @foreach (request()->except(['sort', 'page']) as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                            <select name="sort" onchange="this.form.submit()"
                                    class="px-3 py-2 text-xs font-medium rounded-md border border-stone-200 bg-stone-50 text-stone-700 focus:outline-none focus:border-stone-800 transition-colors {{ in_array($currentSort, ['price_asc', 'price_desc']) ? 'border-[#8B5E3C] font-semibold text-[#8B5E3C]' : '' }}">
                                <option value="popular">{{ __('Harga') }}</option>
                                <option value="price_asc" {{ $currentSort === 'price_asc' ? 'selected' : '' }}>{{ __('Harga: Rendah ke Tinggi') }}</option>
                                <option value="price_desc" {{ $currentSort === 'price_desc' ? 'selected' : '' }}>{{ __('Harga: Tinggi ke Rendah') }}</option>
                            </select>
                        </form>
                    </div>

                    <!-- Right: Quick Pagination Indicator (1/2 < >) -->
                    <div class="flex items-center justify-end space-x-3 text-xs">
                        <span class="text-stone-600 font-semibold">
                            <span class="text-[#8B5E3C]">{{ $products->currentPage() }}</span>/{{ $products->lastPage() }}
                        </span>
                        <div class="inline-flex rounded-md border border-stone-200 overflow-hidden bg-white shadow-2xs">
                            <!-- Prev Page Button -->
                            @if ($products->onFirstPage())
                                <span class="px-2.5 py-1.5 text-stone-300 cursor-not-allowed bg-stone-50 border-r border-stone-200">
                                    &lt;
                                </span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="px-2.5 py-1.5 text-stone-700 hover:bg-stone-100 transition-colors border-r border-stone-200">
                                    &lt;
                                </a>
                            @endif

                            <!-- Next Page Button -->
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="px-2.5 py-1.5 text-stone-700 hover:bg-stone-100 transition-colors">
                                    &gt;
                                </a>
                            @else
                                <span class="px-2.5 py-1.5 text-stone-300 cursor-not-allowed bg-stone-50">
                                    &gt;
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- PRODUCT GRID (Card bergaya e-commerce profesional) -->
                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <!-- Bottom Pagination -->
                    <div class="mt-10 pt-6 border-t border-stone-200">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-20 bg-white border border-stone-200 rounded-2xl p-12">
                        <p class="font-serif-brand text-2xl text-stone-700 mb-2">{{ __('Produk Tidak Ditemukan') }}</p>
                        <p class="text-xs text-stone-500 mb-6">{{ __('Coba sesuaikan batas harga atau kata kunci pencarian Anda.') }}</p>
                        <a href="{{ route('shop') }}" class="inline-block px-6 py-2.5 text-xs font-semibold bg-[#8B5E3C] text-white rounded-full hover:bg-[#1C1917] transition-colors">
                            {{ __('Reset Filter') }}
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </section>

@endsection
