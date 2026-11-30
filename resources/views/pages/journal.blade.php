@extends('layouts.app')

@section('title', __('Journal') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-20 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('EDITORIAL & GAYA HIDUP') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                {{ __('The YMW Journal') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-2xl mx-auto leading-relaxed pt-2">
                {{ __('Inspirasi padu-padan busana, panduan perawatan material pakaian impor, dan catatan estetika kontemporer kurasi YMW Wardrobe.') }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-16">
        
        <!-- Featured Article Banner -->
        <div class="bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs grid grid-cols-1 lg:grid-cols-2">
            <div class="relative aspect-[16/10] lg:aspect-auto">
                <img src="{{ asset('images/hero-banner.jpg') }}" 
                     alt="Capsule Wardrobe YMW" 
                     class="w-full h-full object-cover object-top">
                <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-xs text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full text-stone-900 shadow-xs">
                    {{ __('Pilihan Editor') }}
                </span>
            </div>
            <div class="p-8 sm:p-12 flex flex-col justify-between space-y-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-xs text-stone-500">
                        <span class="text-[#8B5E3C] font-semibold tracking-wider uppercase">Styling Guide</span>
                        <span>•</span>
                        <span>4 Menit Baca</span>
                    </div>
                    <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900 leading-snug">
                        {{ __('Capsule Wardrobe: 7 Pilihan Busana Esensial untuk Tampil Elegan Setiap Hari') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed pt-2">
                        {{ __('Memiliki lemari penuh bukan jaminan mudah berpakaian. Dengan 7 potong busana berpotongan klasik dan palet warna netral, Anda bisa menciptakan lebih dari 20 kombinasi gaya yang selalu memancarkan keanggunan bersahaja.') }}
                    </p>
                </div>
                <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-xs text-stone-500">Oleh Tim Kurasi YMW</span>
                    <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline flex items-center gap-1">
                        {{ __('Lihat Koleksi Terkait') }} &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- 3-Column Article Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Article 1 -->
            <article class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden hover:border-[#8B5E3C]/40 transition-all shadow-xs flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="{{ asset('storage/products/seraphina-minimalist-linen-midi-dress.jpg') }}" 
                             alt="Perawatan Bahan Linen" 
                             class="w-full h-full object-cover object-top group-hover:scale-103 transition-transform duration-500">
                    </div>
                    <div class="p-6 pt-2 space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-stone-500">
                            <span class="text-[#8B5E3C] font-semibold uppercase">Fabric Care</span>
                            <span>•</span>
                            <span>5 Menit Baca</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors leading-snug">
                            {{ __('Panduan Merawat Bahan Linen & Katun Impor agar Awet') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Langkah praktis mencuci pakaian berbahan serat alami dengan air dingin, deterjen lembut, serta teknik menjemur agar serat kain tidak kaku.') }}
                        </p>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline inline-flex items-center gap-1">
                        {{ __('Jelajahi Busana Katun') }} &rarr;
                    </a>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden hover:border-[#8B5E3C]/40 transition-all shadow-xs flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="{{ asset('storage/products/terracotta-flutter-sleeve-knit-top.jpg') }}" 
                             alt="Palet Earth Tone" 
                             class="w-full h-full object-cover object-top group-hover:scale-103 transition-transform duration-500">
                    </div>
                    <div class="p-6 pt-2 space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-stone-500">
                            <span class="text-[#8B5E3C] font-semibold uppercase">Tren Warna</span>
                            <span>•</span>
                            <span>3 Menit Baca</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors leading-snug">
                            {{ __('Earth Tone & Monochrome: Palet Busana Elegan 2026') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Mengapa nuansa cokelat hangat, beige, dan broken white terus menjadi warna favorit busana modern yang tak lekang oleh pergantian musim.') }}
                        </p>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline inline-flex items-center gap-1">
                        {{ __('Lihat Palet Warna YMW') }} &rarr;
                    </a>
                </div>
            </article>

            <!-- Article 3 -->
            <article class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden hover:border-[#8B5E3C]/40 transition-all shadow-xs flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="{{ asset('storage/products/executive-tailored-black-blazer.jpg') }}" 
                             alt="Transisi Gaya Busana" 
                             class="w-full h-full object-cover object-top group-hover:scale-103 transition-transform duration-500">
                    </div>
                    <div class="p-6 pt-2 space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-stone-500">
                            <span class="text-[#8B5E3C] font-semibold uppercase">Lifestyle</span>
                            <span>•</span>
                            <span>4 Menit Baca</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900 group-hover:text-[#8B5E3C] transition-colors leading-snug">
                            {{ __('Transisi Gaya: Dari Jam Kantor Langsung Menuju Akhir Pekan') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ __('Trik cerdas mengubah busana formal kasual menjadi santai hanya dengan melepas outer, mengganti tas, dan menyematkan aksesoris minimalis.') }}
                        </p>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline inline-flex items-center gap-1">
                        {{ __('Eksplorasi Koleksi') }} &rarr;
                    </a>
                </div>
            </article>
        </div>

        <!-- Newsletter Subscription Box in Journal -->
        <div class="bg-[#FAF8F5] p-8 sm:p-12 rounded-3xl border border-stone-200/80 text-center max-w-2xl mx-auto space-y-4">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('NEWSLETTER EKSKLUSIF') }}</span>
            <h3 class="font-serif-brand text-2xl font-bold text-stone-900">{{ __('Dapatkan Inspirasi Gaya Mingguan') }}</h3>
            <p class="text-xs sm:text-sm text-stone-600">
                {{ __('Daftarkan email Anda untuk menerima kurasi tren, akses awal rilisan koleksi baru, dan penawaran spesial member YMW.') }}
            </p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-2 max-w-md mx-auto pt-2">
                @csrf
                <input type="email" name="email" placeholder="{{ __('Alamat email Anda') }}" required
                       class="flex-grow px-4 py-2.5 text-xs bg-white border border-stone-300 rounded-full focus:outline-none focus:border-stone-800 transition-colors">
                <button type="submit" 
                        class="px-6 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors cursor-pointer">
                    {{ __('Langganan') }}
                </button>
            </form>
        </div>
    </div>
@endsection
