@extends('layouts.app')

@section('title', __('Shipping Info') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-16 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('PENGIRIMAN & EKSPEDISI') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 leading-tight">
                {{ __('Shipping Info') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Pengiriman aman, cepat, dan terpercaya ke seluruh pelosok nusantara dari warehouse YMW Wardrobe di Malang, Jawa Timur.') }}
            </p>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        
        <!-- 3 Highlight Pillars -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Cut-off -->
            <div class="bg-white p-7 rounded-2xl border border-stone-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif-brand text-base font-bold text-stone-900">{{ __('Cut-Off Pengiriman 15:00 WIB') }}</h3>
                <p class="text-xs text-stone-600 leading-relaxed">
                    {{ __('Pesanan terverifikasi sebelum pukul 15:00 WIB dikirim di hari yang sama (Senin - Sabtu). Hari Minggu dan tanggal merah libur.') }}
                </p>
            </div>

            <!-- Courier Partners -->
            <div class="bg-white p-7 rounded-2xl border border-stone-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                </div>
                <h3 class="font-serif-brand text-base font-bold text-stone-900">{{ __('Mitra Ekspedisi Tepercaya') }}</h3>
                <p class="text-xs text-stone-600 leading-relaxed">
                    {{ __('Bekerja sama dengan JNE, J&T Express, dan SiCepat dengan pilihan layanan Reguler, Next Day, maupun Kargo.') }}
                </p>
            </div>

            <!-- Protective Packaging -->
            <div class="bg-white p-7 rounded-2xl border border-stone-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="font-serif-brand text-base font-bold text-stone-900">{{ __('Kemasan Rapi & Higienis') }}</h3>
                <p class="text-xs text-stone-600 leading-relaxed">
                    {{ __('Setiap helai pakaian dilindungi plastik steril dan polymailer anti-air untuk menjamin keutuhan produk hingga ke tangan Anda.') }}
                </p>
            </div>
        </div>

        <!-- Shipping Estimation Table -->
        <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs">
            <div class="px-6 py-5 border-b border-stone-200 bg-[#FAF8F5]">
                <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Estimasi Waktu Pengiriman') }}</h3>
                <p class="text-xs text-stone-500 mt-0.5">{{ __('Waktu perkiraan dihitung sejak paket diserahkan kepada kurir mitra.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-stone-200 bg-stone-50/70 text-stone-700 font-semibold">
                            <th class="py-3.5 px-6">{{ __('Wilayah Tujuan') }}</th>
                            <th class="py-3.5 px-6">{{ __('Layanan Reguler') }}</th>
                            <th class="py-3.5 px-6">{{ __('Layanan Express (Next Day)') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-600">
                        <tr>
                            <td class="py-4 px-6 font-medium text-stone-900">Jawa Timur & sekitarnya</td>
                            <td class="py-4 px-6">1 – 2 Hari Kerja</td>
                            <td class="py-4 px-6 text-[#8B5E3C] font-medium">1 Hari (Esok Tiba)</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 font-medium text-stone-900">Jabodetabek, Jawa Barat, Jawa Tengah</td>
                            <td class="py-4 px-6">2 – 3 Hari Kerja</td>
                            <td class="py-4 px-6 text-[#8B5E3C] font-medium">1 – 2 Hari Kerja</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 font-medium text-stone-900">Bali & Nusa Tenggara</td>
                            <td class="py-4 px-6">2 – 4 Hari Kerja</td>
                            <td class="py-4 px-6 text-[#8B5E3C] font-medium">2 Hari Kerja</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 font-medium text-stone-900">Sumatra, Kalimantan, Sulawesi</td>
                            <td class="py-4 px-6">3 – 5 Hari Kerja</td>
                            <td class="py-4 px-6 text-[#8B5E3C] font-medium">2 – 3 Hari Kerja</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-6 font-medium text-stone-900">Maluku & Papua</td>
                            <td class="py-4 px-6">4 – 7 Hari Kerja</td>
                            <td class="py-4 px-6 text-[#8B5E3C] font-medium">3 – 4 Hari Kerja</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tracking CTA -->
        <div class="bg-gradient-to-r from-stone-900 to-stone-800 text-white rounded-2xl p-8 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center sm:text-left">
                <h3 class="font-serif-brand text-xl font-bold">{{ __('Sudah Memiliki Pesanan?') }}</h3>
                <p class="text-xs sm:text-sm text-stone-300 max-w-lg">
                    {{ __('Periksa nomor resi dan pergerakan kurir secara instan melalui halaman lacak pesanan kami.') }}
                </p>
            </div>
            <a href="{{ route('track-order') }}" 
               class="px-6 py-3 bg-white text-stone-900 text-xs font-semibold rounded-full hover:bg-stone-100 transition-colors shrink-0 shadow-xs">
                {{ __('Lacak Status Pesanan') }}
            </a>
        </div>
    </div>
@endsection
