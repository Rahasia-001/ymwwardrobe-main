@extends('layouts.app')

@section('title', __('Size Guide') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-16 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('PANDUAN UKURAN & SILUET') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 leading-tight">
                {{ __('Size Guide') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Pastikan busana pilihan Anda pas dan nyaman dikenakan. Gunakan panduan ukuran berikut sebelum menyelesaikan pemesanan.') }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        
        <!-- How to Measure Cards -->
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('PETUNJUK PENGUKURAN') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('Cara Mengukur Tubuh dengan Tepat') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Bust -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-stone-200/80 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">01</span>
                    <h4 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Lingkar Dada (Bust)') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Lilitkan meteran kain mengelilingi bagian dada yang paling penuh. Pastikan meteran rata horizontal di bagian punggung.') }}
                    </p>
                </div>

                <!-- Waist -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-stone-200/80 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">02</span>
                    <h4 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Lingkar Pinggang (Waist)') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Ukur keliling bagian pinggang yang paling ramping, biasanya terletak 2-3 cm di atas pusar dalam posisi bernapas santai.') }}
                    </p>
                </div>

                <!-- Hips -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-stone-200/80 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">03</span>
                    <h4 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Lingkar Pinggul (Hips)') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Rapatkan kedua tumit dan ukur melingkar pada bagian pinggul dan bokong yang paling menonjol.') }}
                    </p>
                </div>

                <!-- Length -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-stone-200/80 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">04</span>
                    <h4 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Panjang Baju (Length)') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Tarik meteran lurus dari titik tertinggi pundak (dekat leher) hingga batas bawah keliman busana yang diinginkan.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Size Chart 1: Tops & Blouses -->
        <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs space-y-0">
            <div class="px-6 py-5 border-b border-stone-200 bg-[#FAF8F5] flex items-center justify-between">
                <div>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Tabel Ukuran Atasan (Tops, Kemeja & Knitwear)') }}</h3>
                    <p class="text-xs text-stone-500 mt-0.5">{{ __('Semua ukuran disajikan dalam satuan sentimeter (cm) dengan toleransi jahitan 1-2 cm.') }}</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-stone-100 text-stone-700 rounded-md">Atasan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-stone-200 bg-stone-50/70 text-stone-700 font-semibold">
                            <th class="py-3.5 px-6">Ukuran (Size)</th>
                            <th class="py-3.5 px-6">Lingkar Dada (cm)</th>
                            <th class="py-3.5 px-6">Panjang Baju (cm)</th>
                            <th class="py-3.5 px-6">Panjang Lengan (cm)</th>
                            <th class="py-3.5 px-6">Lebar Bahu (cm)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-600">
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">S (Small)</td>
                            <td class="py-3.5 px-6">88 – 92</td>
                            <td class="py-3.5 px-6">62</td>
                            <td class="py-3.5 px-6">54</td>
                            <td class="py-3.5 px-6">38</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">M (Medium)</td>
                            <td class="py-3.5 px-6">94 – 98</td>
                            <td class="py-3.5 px-6">64</td>
                            <td class="py-3.5 px-6">55</td>
                            <td class="py-3.5 px-6">40</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">L (Large)</td>
                            <td class="py-3.5 px-6">100 – 106</td>
                            <td class="py-3.5 px-6">66</td>
                            <td class="py-3.5 px-6">56</td>
                            <td class="py-3.5 px-6">42</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">XL (Extra Large)</td>
                            <td class="py-3.5 px-6">108 – 114</td>
                            <td class="py-3.5 px-6">68</td>
                            <td class="py-3.5 px-6">57</td>
                            <td class="py-3.5 px-6">44</td>
                        </tr>
                        <tr class="bg-amber-50/40">
                            <td class="py-3.5 px-6 font-semibold text-[#8B5E3C]">All Size / Free Size</td>
                            <td class="py-3.5 px-6 font-medium">96 – 110</td>
                            <td class="py-3.5 px-6 font-medium">65</td>
                            <td class="py-3.5 px-6 font-medium">55</td>
                            <td class="py-3.5 px-6 font-medium">Drop Shoulder</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Size Chart 2: Bottoms -->
        <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs space-y-0">
            <div class="px-6 py-5 border-b border-stone-200 bg-[#FAF8F5] flex items-center justify-between">
                <div>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Tabel Ukuran Celana & Bawahan (Bottoms)') }}</h3>
                    <p class="text-xs text-stone-500 mt-0.5">{{ __('Pengukuran lingkar pinggang dengan karet elastis dihitung posisi relaks s/d melar maksimal.') }}</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-stone-100 text-stone-700 rounded-md">Bawahan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-stone-200 bg-stone-50/70 text-stone-700 font-semibold">
                            <th class="py-3.5 px-6">Ukuran (Size)</th>
                            <th class="py-3.5 px-6">Lingkar Pinggang (cm)</th>
                            <th class="py-3.5 px-6">Lingkar Pinggul (cm)</th>
                            <th class="py-3.5 px-6">Panjang Celana (cm)</th>
                            <th class="py-3.5 px-6">Lingkar Paha (cm)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-600">
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">S (27 - 28)</td>
                            <td class="py-3.5 px-6">64 – 72</td>
                            <td class="py-3.5 px-6">92</td>
                            <td class="py-3.5 px-6">96</td>
                            <td class="py-3.5 px-6">56</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">M (29 - 30)</td>
                            <td class="py-3.5 px-6">68 – 78</td>
                            <td class="py-3.5 px-6">96</td>
                            <td class="py-3.5 px-6">98</td>
                            <td class="py-3.5 px-6">60</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">L (31 - 32)</td>
                            <td class="py-3.5 px-6">74 – 84</td>
                            <td class="py-3.5 px-6">102</td>
                            <td class="py-3.5 px-6">100</td>
                            <td class="py-3.5 px-6">64</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 font-semibold text-stone-900">XL (33 - 34)</td>
                            <td class="py-3.5 px-6">80 – 90</td>
                            <td class="py-3.5 px-6">108</td>
                            <td class="py-3.5 px-6">101</td>
                            <td class="py-3.5 px-6">68</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Consultation Banner -->
        <div class="bg-[#FAF8F5] p-8 rounded-2xl border border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="space-y-1 text-center sm:text-left">
                <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Ragu dengan Ukuran Anda?') }}</h3>
                <p class="text-xs sm:text-sm text-stone-600">
                    {{ __('Kirimkan tinggi dan berat badan Anda ke CS kami untuk rekomendasi ukuran terbaik.') }}
                </p>
            </div>
            <a href="https://wa.me/6285963952243?text=Halo%20YMW,%20saya%20mau%20konsultasi%20ukuran%20baju." target="_blank" rel="noopener"
               class="px-5 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors shadow-xs shrink-0">
                {{ __('Konsultasi Ukuran Gratis') }}
            </a>
        </div>
    </div>
@endsection
