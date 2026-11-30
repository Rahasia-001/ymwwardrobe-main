@extends('layouts.app')

@section('title', __('About YMW') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-20 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('TENTANG KAMI') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                {{ __('Effortless Elegance for Everyday Living') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-2xl mx-auto leading-relaxed pt-2">
                {{ __('YMW Wardrobe adalah kurasi busana kontemporer wanita yang memadukan keanggunan abadi, mutu material impor pilihan, dan kenyamanan siluet harian.') }}
            </p>
        </div>
    </section>

    <!-- Brand Philosophy Section -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="space-y-5 text-stone-700">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('FILOSOFI KAMI') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('Bukan Sekadar Mode, Melainkan Rasa Percaya Diri') }}
                </h2>
                <p class="text-xs sm:text-sm leading-relaxed">
                    {{ __('Kami percaya bahwa busana yang tepat tidak harus rumit atau berlebihan. Busana terbaik adalah busana yang membuat pemakainya merasa nyaman, leluasa bergerak, dan percaya diri dari pagi hingga malam hari.') }}
                </p>
                <p class="text-xs sm:text-sm leading-relaxed">
                    {{ __('Setiap helai pakaian di YMW Wardrobe melalui proses kurasi ketat terhadap komposisi kain, kerapian jahitan, dan fleksibilitas padu-padan. Kami memilih potongan yang tahan lama melampaui tren sesaat (*timeless silhouette*).') }}
                </p>
            </div>
            <div class="relative aspect-[4/5] rounded-2xl overflow-hidden shadow-md bg-stone-100">
                <img src="{{ asset('storage/products/seraphina-minimalist-linen-midi-dress.jpg') }}" 
                     alt="YMW Wardrobe Philosophy" 
                     class="w-full h-full object-cover object-top">
            </div>
        </div>
    </section>

    <!-- 3 Core Commitments -->
    <section class="bg-white py-20 border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('KOMITMEN YMW') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('Tiga Landasan Utama Kurasi Kami') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- 1 -->
                <div class="bg-[#FAF8F5] p-8 rounded-2xl border border-stone-200/80 space-y-4">
                    <span class="text-[#8B5E3C] font-mono text-sm font-bold">01</span>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Material Terpilih & Breathable') }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        {{ __('Kami mengutamakan serat katun premium, linen bertekstur, rajut lembut, serta sutra voile yang adem dan ramah untuk iklim tropis Indonesia.') }}
                    </p>
                </div>

                <!-- 2 -->
                <div class="bg-[#FAF8F5] p-8 rounded-2xl border border-stone-200/80 space-y-4">
                    <span class="text-[#8B5E3C] font-mono text-sm font-bold">02</span>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Potongan Presisi & Siluet Modern') }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        {{ __('Setiap pakaian dirancang dengan potongan proporsional yang melengkapi berbagai bentuk tubuh perempuan Asia secara anggun dan natural.') }}
                    </p>
                </div>

                <!-- 3 -->
                <div class="bg-[#FAF8F5] p-8 rounded-2xl border border-stone-200/80 space-y-4">
                    <span class="text-[#8B5E3C] font-mono text-sm font-bold">03</span>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Inspeksi Kualitas Berlapis') }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        {{ __('Sebelum dikemas, setiap produk diperiksa helai demi helai oleh tim Quality Control kami untuk memastikan tidak ada cacat jahitan maupun kancing yang longgar.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location & Heritage Banner -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="bg-[#FAF8F5] p-8 sm:p-12 rounded-3xl border border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-8">
            <div class="space-y-3 text-center sm:text-left">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('LOKASI KAMI') }}</span>
                <h3 class="font-serif-brand text-2xl font-bold text-stone-900">{{ __('Warehouse & Studio Malang') }}</h3>
                <p class="text-xs sm:text-sm text-stone-600 max-w-xl leading-relaxed">
                    {{ __('Berlokasi di kota sejuk Malang, Jawa Timur. Seluruh proses kurasi, pemotretan produk, kendali mutu, dan pengiriman paket dilakukan langsung oleh tim in-house kami.') }}
                </p>
            </div>
            <div class="flex flex-col gap-3 shrink-0">
                <a href="{{ route('journey') }}" 
                   class="px-6 py-3 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors text-center shadow-xs">
                    {{ __('Baca Kisah Brand (Our Story)') }}
                </a>
                <a href="{{ route('shop') }}" 
                   class="px-6 py-3 bg-white border border-stone-300 text-stone-800 text-xs font-semibold rounded-full hover:bg-stone-50 transition-colors text-center">
                    {{ __('Jelajahi Koleksi Kami') }}
                </a>
            </div>
        </div>
    </section>
@endsection
