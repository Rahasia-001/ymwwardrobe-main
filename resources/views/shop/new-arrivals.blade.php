@extends('layouts.app')

@section('title', 'New Arrivals - YMW Wardrobe')

@section('content')

    <!-- Editorial Hero Header -->
    <section class="relative bg-gradient-to-b from-[#F7EFE9] via-[#FAF8F5] to-[#FAF8F5] border-b border-stone-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="font-serif-brand text-4xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                New Arrivals
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Koleksi busana dan aksesori impor terbaru dengan material pilihan dan siluet modern yang dirancang untuk melengkapi gaya sehari-hari.') }}
            </p>
        </div>
    </section>

    <!-- Filter Kategori Cepat (Quick Category Tabs) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4">
        <div class="flex items-center justify-between border-b border-stone-200 pb-4 overflow-x-auto scrollbar-none">
            <div class="flex items-center space-x-2">
                <a href="{{ route('new-arrivals') }}" 
                   class="px-4 py-2 text-xs font-semibold rounded-full whitespace-nowrap transition-colors {{ !request('category') ? 'bg-[#1C1917] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                    {{ __('Semua Rilisan') }} ({{ $products->count() }})
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('new-arrivals', ['category' => $cat->slug]) }}" 
                       class="px-4 py-2 text-xs font-semibold rounded-full whitespace-nowrap transition-colors {{ request('category') === $cat->slug ? 'bg-[#1C1917] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                        {{ __($cat->name) }}
                    </a>
                @endforeach
            </div>

            <div class="hidden sm:flex items-center space-x-2 text-xs text-stone-500">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="font-medium">{{ __('Stok Tersedia') }}</span>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($products->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" badge-mode="new-arrival" default-category="New Arrival" :show-stock="true" />
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-white border border-stone-200 rounded-2xl p-12">
                <p class="font-serif-brand text-2xl text-stone-700 mb-2">{{ __('Belum Ada Rilisan Baru pada Kategori Ini') }}</p>
                <p class="text-xs text-stone-500 mb-6">{{ __('Silakan periksa kategori lain atau jelajahi katalog lengkap kami.') }}</p>
                <a href="{{ route('new-arrivals') }}" class="inline-block px-6 py-2.5 text-xs font-semibold bg-[#1C1917] text-white rounded-full hover:bg-stone-800 transition-colors">
                    {{ __('Lihat Semua Rilisan Baru') }}
                </a>
            </div>
        @endif
    </section>

    <!-- Lookbook & Styling Guide Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-[#ECE5DD]/70 rounded-2xl p-8 sm:p-12 border border-stone-200/80">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="space-y-4">
                    <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('INSPIRASI GAYA') }}</span>
                    <h2 class="font-serif-brand text-3xl font-bold text-stone-900">
                        The Art of Layering
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-700 leading-relaxed">
                        {{ __('Koleksi New Arrivals musim ini dirancang dengan prinsip modularitas. Padukan kemeja katun ringan dengan outerwear kasmir bertekstur lembut untuk tampilan chic bersahaja dari pagi hingga malam hari.') }}
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('shop') }}" 
                           class="inline-block px-6 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shadow-xs">
                            {{ __('Eksplorasi Padu Padan &rarr;') }}
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden shadow-xs">
                        <img src="{{ asset('storage/products/nautical-two-tone-sailor-dress.jpg') }}" 
                             alt="Lookbook 1" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="aspect-[3/4] rounded-xl overflow-hidden shadow-xs mt-6">
                        <img src="{{ asset('storage/products/seraphina-minimalist-linen-midi-dress.jpg') }}" 
                             alt="Lookbook 2" class="w-full h-full object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
