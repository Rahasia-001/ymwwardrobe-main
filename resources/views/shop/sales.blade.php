@extends('layouts.app')

@section('title', 'Sales - YMW Wardrobe')

@section('content')

    <!-- Hero Header with Maroon Accent -->
    <section class="relative bg-gradient-to-b from-[#FAF1F0] to-[#FAF8F5] border-b border-stone-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#7F1D1D] block">{{ __('PENAWARAN SPESIAL') }}</span>
            <h1 class="font-serif-brand text-4xl sm:text-5xl font-bold text-stone-900">
                Seasonal Sale
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed">
                {{ __('Penawaran khusus untuk koleksi pilihan berkualitas tinggi. Setiap item diproduksi dengan standar keunggulan yang sama, kini hadir dengan nilai lebih istimewa.') }}
            </p>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-8 border-b border-stone-200 pb-4">
            <p class="text-xs text-stone-500 font-medium">{{ __('Menampilkan') }} {{ $products->count() }} {{ __('hasil') }}</p>
            <div class="flex items-center space-x-1 text-xs text-[#7F1D1D] font-semibold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span>{{ __('Diskon Terbatas') }}</span>
            </div>
        </div>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" badge-mode="sale" default-category="Sales" price-color="text-[#7F1D1D]" />
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-white border border-stone-200 rounded-2xl p-12">
                <p class="font-serif-brand text-2xl text-stone-700 mb-2">{{ __('Tidak Ada Promo Aktif Saat Ini') }}</p>
                <p class="text-xs text-stone-500 mb-6">{{ __('Nantikan promo berkala dan penawaran musiman berikutnya dari YMW Wardrobe.') }}</p>
                <a href="{{ route('shop') }}" class="inline-block px-6 py-2.5 text-xs font-semibold bg-[#1C1917] text-white rounded-full hover:bg-stone-800 transition-colors">
                    {{ __('Lihat Semua Produk') }}
                </a>
            </div>
        @endif
    </section>

@endsection
