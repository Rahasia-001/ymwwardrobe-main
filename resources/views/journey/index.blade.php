@extends('layouts.app')

@section('title', __('Our Journey') . ' - YMW Wardrobe')

@section('content')

    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-20 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
            <h1 class="font-serif-brand text-4xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                {{ __('Our Journey') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-2xl mx-auto leading-relaxed pt-2">
                {{ __('Perjalanan dari usaha busana keluarga hingga menjadi platform kurasi fashion impor terpercaya yang mengutamakan mutu bahan, kenyamanan pakai, dan siluet modern.') }}
            </p>
        </div>
    </section>

    <!-- Narrative Section: The Origin Story -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Story Text -->
            <div class="space-y-5 text-stone-700">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('AWAL MULA') }}</span>
                <h2 class="font-serif-brand text-3xl font-bold text-stone-900">
                    {{ __('Bermula dari Cinta Seorang Ibu pada Kualitas') }}
                </h2>
                <p class="text-xs sm:text-sm leading-relaxed">
                    {{ __('YMW Wardrobe bermula dari usaha keluarga yang dijalankan oleh Ibu dengan nama') }} <strong>YMW Collection</strong> {{ __('di Shopee, menjual aneka tas, baju, celana, dan hijab pilihan kepada pelanggan setia di seluruh Indonesia.') }}
                </p>
                <p class="text-xs sm:text-sm leading-relaxed">
                    {{ __('Melihat tingginya antusiasme pelanggan serta keinginan untuk menghadirkan pengalaman belanja yang lebih personal, lahirlah website mandiri ini. Kami ingin setiap busana yang sampai ke tangan kamu memberikan rasa percaya diri, kenyamanan pemakaian sehari-hari, dan mutu bahan yang teruji.') }}
                </p>
            </div>

            <!-- Story Image -->
            <div class="relative aspect-[4/5] rounded-2xl overflow-hidden shadow-md bg-stone-100">
                <img src="{{ asset('storage/products/candy-pastel-hooded-windbreaker.jpg') }}" 
                     alt="YMW Collection Journey" 
                     class="w-full h-full object-cover object-top">
            </div>
        </div>
    </section>

    <!-- 4 Core Pillars Section (Redesigned: High-End Fashion Editorial) -->
    <section class="bg-[#FAF8F5] py-20 border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('STANDAR KUALITAS KAMI') }}</span>
                <h2 class="font-serif-brand text-3xl sm:text-4xl font-bold text-stone-900">
                    {{ __('Dedikasi pada Kualitas & Kenyamanan') }}
                </h2>
                <p class="text-xs sm:text-sm text-stone-600">
                    {{ __('Prinsip kurasi yang membedakan setiap helai busana impor pilihan di YMW Wardrobe.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                <!-- Pillar 1 -->
                <div class="group bg-white p-7 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/50 transition-all duration-300 hover:shadow-xs flex flex-col justify-between space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C] group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors duration-300">
                            <!-- Star / Sparkle Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <span class="font-mono text-xs font-bold text-stone-300 group-hover:text-[#8B5E3C] transition-colors">01</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors">
                            {{ __('Kurasi Impor Pilihan') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Setiap busana dan aksesori dipilih melalui seleksi cermat untuk memastikan standar mutu kain dan kerapian jahitan terbaik.') }}
                        </p>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="group bg-white p-7 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/50 transition-all duration-300 hover:shadow-xs flex flex-col justify-between space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C] group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors duration-300">
                            <!-- Quality Shield Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="font-mono text-xs font-bold text-stone-300 group-hover:text-[#8B5E3C] transition-colors">02</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors">
                            {{ __('Kenyamanan Pemakaian') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Mengutamakan kenyamanan pemakaian sepanjang hari dengan material yang lembut di kulit, adem, dan pas di tubuh.') }}
                        </p>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="group bg-white p-7 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/50 transition-all duration-300 hover:shadow-xs flex flex-col justify-between space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C] group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors duration-300">
                            <!-- Silhouette Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <span class="font-mono text-xs font-bold text-stone-300 group-hover:text-[#8B5E3C] transition-colors">03</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors">
                            {{ __('Siluet Versatile & Timeless') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Desain modern yang mudah dipadukan untuk beragam aktivitas, mulai dari suasana santai, bekerja, hingga bepergian.') }}
                        </p>
                    </div>
                </div>

                <!-- Pillar 4 -->
                <div class="group bg-white p-7 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/50 transition-all duration-300 hover:shadow-xs flex flex-col justify-between space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C] group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors duration-300">
                            <!-- Price Tag Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <span class="font-mono text-xs font-bold text-stone-300 group-hover:text-[#8B5E3C] transition-colors">04</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors">
                            {{ __('Harga Transparan & Wajar') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Menghadirkan busana impor berkualitas dengan harga yang wajar dan sepadan langsung kepada pelanggan tanpa perantara berlebihan.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 py-20 text-center space-y-6">
        <h2 class="font-serif-brand text-3xl sm:text-4xl font-bold text-stone-900">
            {{ __('Jadilah Bagian dari Perjalanan Kami') }}
        </h2>
        <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed">
            {{ __('Temukan koleksi pakaian yang tidak hanya mempercantik penampilan Anda hari ini, tetapi juga tetap istimewa bertahun-tahun ke depan.') }}
        </p>
        <div class="pt-2">
            <a href="{{ route('shop') }}" 
               class="inline-block px-8 py-3 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shadow-sm">
                {{ __('Mulai Belanja Koleksi') }}
            </a>
        </div>
    </section>

@endsection
