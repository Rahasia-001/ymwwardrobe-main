@extends('layouts.app')

@section('title', 'YMW Wardrobe - Curated Contemporary Fashion')

@section('content')

    <!-- 1. Hero Section (Full Viewport Height & Editorial Look) -->
    <section class="relative w-full h-[calc(100vh-5rem)] min-h-[580px] bg-stone-950 overflow-hidden flex items-center">
        <!-- Hero Background Editorial Image -->
        <img src="{{ asset('images/hero-banner.jpg') }}" 
             alt="YMW Wardrobe Collection" 
             class="absolute inset-0 w-full h-full object-cover object-top brightness-90">
        <!-- Cinematic Dark Overlay Gradient -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/50 to-black/20"></div>

        <!-- Hero Content -->
        <div class="relative max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 flex flex-col justify-center">
            <div class="max-w-2xl text-white space-y-5">
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-[1.08] text-white">
                    Elevate Your Style
                </h1>
                <p class="text-sm sm:text-base text-stone-200/90 max-w-lg leading-relaxed font-normal">
                    {{ __('Kurasi busana impor pilihan dengan material berkualitas tinggi dan siluet modern yang dirancang untuk kenyamanan sepanjang hari.') }}
                </p>
                <div class="pt-3 flex items-center space-x-4">
                    <a href="{{ route('shop') }}" 
                       class="inline-flex items-center space-x-2 px-8 py-3.5 bg-white text-[#1C1917] font-semibold text-xs rounded-full hover:bg-stone-100 transition-all active:scale-95 shadow-lg">
                        <span>{{ __('Jelajahi') }}</span>
                    </a>
                    <a href="{{ route('new-arrivals') }}" 
                       class="inline-block px-7 py-3.5 border border-white/60 text-white font-medium text-xs rounded-full hover:bg-white/15 transition-all">
                        {{ __('New Arrivals') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Subtle Scroll Down Indicator -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/50 text-[10px] font-medium tracking-widest uppercase flex flex-col items-center space-y-1 animate-bounce pointer-events-none">
            <span>Scroll</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </section>

    <!-- 4. Brand Statement -->
    <section class="py-12 text-center bg-[#FAF8F5]">
        <div class="mx-auto px-4 sm:px-6">
            <p class="font-serif-brand text-xl sm:text-2xl text-stone-800 leading-relaxed font-normal">
                {{ __('Koleksi busana pilihan dengan siluet kontemporer dan material berkualitas.') }}<br class="hidden sm:inline">
                {{ __('Dirancang untuk kenyamanan dan gaya percaya diri setiap hari.') }}
            </p>
        </div>
    </section>

    <!-- 5. Trio Collection Banners -->
    <section id="new-arrivals" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: New Arrivals -->
            <a href="{{ route('new-arrivals') }}" class="group relative aspect-[3/4] overflow-hidden rounded-xl bg-stone-100 shadow-xs">
                <img src="{{ asset('storage/products/candy-pastel-hooded-windbreaker.jpg') }}" 
                     alt="New Arrivals" 
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <span class="block text-[11px] tracking-widest uppercase font-semibold text-stone-300 mb-1">{{ __('KOLEKSI') }}</span>
                    <h3 class="font-serif-brand text-2xl font-bold">New Arrivals</h3>
                    <span class="text-xs text-[#E8D1BA] group-hover:underline">{{ __('Jelajahi') }}</span>
                </div>
            </a>

            <!-- Card 2: The Casual Edit -->
            <a href="{{ route('shop', ['category' => 'baju']) }}" class="group relative aspect-[3/4] overflow-hidden rounded-xl bg-stone-100 shadow-xs">
                <img src="{{ asset('storage/products/aurelia-ruffle-peplum-blouse.jpg') }}" 
                     alt="The Casual Edit" 
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <span class="block text-[11px] tracking-widest uppercase font-semibold text-stone-300 mb-1">{{ __('KOLEKSI') }}</span>
                    <h3 class="font-serif-brand text-2xl font-bold">The Casual Edit</h3>
                    <span class="text-xs text-[#E8D1BA] group-hover:underline">{{ __('Jelajahi') }}</span>
                </div>
            </a>

            <!-- Card 3: Best-Sellers -->
            <a href="{{ route('shop', ['sort' => 'bestseller']) }}" class="group relative aspect-[3/4] overflow-hidden rounded-xl bg-stone-100 shadow-xs">
                <img src="{{ asset('storage/products/executive-tailored-black-blazer.jpg') }}" 
                     alt="Best Sellers" 
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <span class="block text-[11px] tracking-widest uppercase font-semibold text-stone-300 mb-1">{{ __('KOLEKSI') }}</span>
                    <h3 class="font-serif-brand text-2xl font-bold">Best Sellers</h3>
                    <span class="text-xs text-[#E8D1BA] group-hover:underline">{{ __('Jelajahi') }}</span>
                </div>
            </a>
        </div>
    </section>

    <!-- 6. Editor's Pick Section ("What to Wear Now") -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block mb-1">{{ __('PILIHAN EDITOR') }}</span>
                <h2 class="font-serif-brand text-3xl font-bold text-stone-900">What to Wear Now</h2>
            </div>
            <a href="{{ route('shop') }}" class="text-xs font-semibold text-stone-700 hover:text-[#8B5E3C] flex items-center space-x-1 transition-colors">
                <span>{{ __('View All') }}</span>
                <span></span>
            </a>
        </div>

        <!-- 6-Column Product Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
            @forelse ($editorPicks as $product)
                <x-product-card :product="$product" badge-mode="sale-only" />
            @empty
                <div class="col-span-full py-12 text-center text-stone-500 text-sm">
                    {{ __('Belum ada produk pilihan editor.') }}
                </div>
            @endforelse
        </div>
    </section>

    <!-- 7. Duo Promo Banners (The Smart Chic & Ready To Go) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Banner: The Smart Chic -->
            <a href="{{ route('shop', ['category' => 'baju']) }}" class="relative aspect-[16/10] rounded-xl overflow-hidden group shadow-xs bg-stone-200 block">
                <img src="{{ asset('storage/products/chloe-off-shoulder-lace-blouse.jpg') }}" 
                     alt="The Smart Chic" 
                     class="w-full h-full object-cover object-[center_18%] group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white space-y-1">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-stone-300">{{ __('KOLEKSI KERJA & KASUAL') }}</span>
                    <h3 class="font-serif-brand text-2xl sm:text-3xl font-bold">The Smart Chic</h3>
                    <p class="text-xs text-[#E8D1BA] group-hover:underline">{{ __('Lihat Koleksi') }}</p>
                </div>
            </a>

            <!-- Right Banner: Ready To Go -->
            <a href="{{ route('shop', ['category' => 'dress']) }}" class="relative aspect-[16/10] rounded-xl overflow-hidden group shadow-xs bg-stone-200 block">
                <img src="{{ asset('storage/products/nautical-two-tone-sailor-dress.jpg') }}" 
                     alt="Ready To Go" 
                     class="w-full h-full object-cover object-[center_18%] group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white space-y-1">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-stone-300">{{ __('AKHIR PEKAN & TRAVELING') }}</span>
                    <h3 class="font-serif-brand text-2xl sm:text-3xl font-bold">Ready To Go</h3>
                    <p class="text-xs text-[#E8D1BA] group-hover:underline">{{ __('Lihat Koleksi') }}</p>
                </div>
            </a>
        </div>
    </section>

    <!-- 8. Brand Philosophy Section -->
    <section id="journey" class="bg-[#FAF8F5] border-y border-stone-200/80 mt-12 py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-4">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('FILOSOFI KAMI') }}</span>
            <h2 class="font-serif-brand text-3xl sm:text-4xl font-bold text-stone-900">
                {{ __('Dedikasi pada Kualitas & Kenyamanan') }}
            </h2>
            <p class="text-xs sm:text-sm text-stone-700 leading-relaxed max-w-2xl mx-auto pt-2">
                {{ __('Kami mengutamakan kurasi kualitas, kenyamanan bahan, dan presisi siluet dalam setiap produk. YMW Wardrobe hadir untuk menghadirkan busana impor pilihan yang tak lekang oleh waktu dan mudah dipadukan setiap saat.') }}
            </p>
            <div class="pt-4">
                <a href="{{ route('journey') }}" class="inline-block px-6 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shadow-xs">
                    {{ __('Baca Kisah Lengkap') }}
                </a>
            </div>
        </div>
    </section>

    <!-- 9. Instagram Showcase Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block mb-1">@YMWWARDROBE</span>
        <h2 class="font-serif-brand text-3xl font-bold text-stone-900 mb-8">Shop Instagram</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="aspect-square rounded-xl overflow-hidden group shadow-xs bg-stone-100 relative">
                <img src="{{ asset('storage/products/aurelia-ruffle-peplum-blouse.jpg') }}" 
                     alt="Instagram feed 1" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="aspect-square rounded-xl overflow-hidden group shadow-xs bg-stone-100 relative">
                <img src="{{ asset('storage/products/emerald-lace-trim-cardigan.jpg') }}" 
                     alt="Instagram feed 2" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="aspect-square rounded-xl overflow-hidden group shadow-xs bg-stone-100 relative">
                <img src="{{ asset('storage/products/sakura-spring-bomber-jacket.jpg') }}" 
                     alt="Instagram feed 3" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="aspect-square rounded-xl overflow-hidden group shadow-xs bg-stone-100 relative">
                <img src="{{ asset('storage/products/crimson-chain-cold-shoulder-blouse.jpg') }}" 
                     alt="Instagram feed 4" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="aspect-square rounded-xl overflow-hidden group shadow-xs bg-stone-100 relative">
                <img src="{{ asset('storage/products/sunny-illustrated-pocket-shirt.jpg') }}" 
                     alt="Instagram feed 5" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
        </div>
    </section>

@endsection
