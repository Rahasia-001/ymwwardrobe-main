@extends('layouts.app')

@section('title', __('Careers') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-20 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('BERGABUNG BERSAMA KAMI') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                {{ __('Grow Your Passion in Contemporary Fashion') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-2xl mx-auto leading-relaxed pt-2">
                {{ __('Jadilah bagian dari tim kreatif dan dinamis di YMW Wardrobe. Bersama-sama kami membangun standar baru pengalaman belanja busana kontemporer di Indonesia.') }}
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-20">
        
        <!-- Work Culture / Perks -->
        <div class="space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('KENAPA YMW') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('Keuntungan Bekerja Bersama Kami') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Perk 1 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Kompensasi Kompetitif') }}</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Gaji pokok menarik ditambah bonus kinerja bulanan dan insentif pencapaian target tim.') }}
                    </p>
                </div>

                <!-- Perk 2 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Diskon Busana Karyawan') }}</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Potongan harga khusus karyawan untuk seluruh koleksi baju, celana, hijab, dan tas impor YMW.') }}
                    </p>
                </div>

                <!-- Perk 3 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Ruang Belajar & Kreasi') }}</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Dukungan penuh untuk bereksperimen dengan tren konten baru, fotografi editorial, dan kurasi gaya.') }}
                    </p>
                </div>

                <!-- Perk 4 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-serif-brand font-bold text-stone-900 text-sm">{{ __('Lingkungan Kerja Hangat') }}</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Budaya kerja kekeluargaan yang kolaboratif, bebas micromanagement, dan saling mendukung.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Open Positions List -->
        <div class="space-y-6">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('POSISI TERBUKA') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('Lowongan Tersedia Saat Ini') }}
                </h2>
            </div>

            <div class="space-y-4">
                <!-- Position 1 -->
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#8B5E3C]/50 transition-all shadow-xs">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-semibold tracking-wider uppercase px-2.5 py-0.5 bg-amber-50 text-[#8B5E3C] rounded-full border border-amber-200/80">Kreatif</span>
                            <span class="text-xs text-stone-500">Malang, Jawa Timur • Full-time</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Social Media Specialist & Content Creator') }}</h3>
                        <p class="text-xs text-stone-600 max-w-2xl">
                            {{ __('Mengonsep dan memproduksi video reels/TikTok fashion try-on, styling tips, dan mengelola komunitas online YMW Wardrobe.') }}
                        </p>
                    </div>
                    <a href="mailto:halo@ymwwardrobe.id?subject=[Lamaran]%20Social%20Media%20Specialist%20-%20Nama"
                       class="px-5 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shrink-0 text-center">
                        {{ __('Lamar Sekarang') }}
                    </a>
                </div>

                <!-- Position 2 -->
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#8B5E3C]/50 transition-all shadow-xs">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-semibold tracking-wider uppercase px-2.5 py-0.5 bg-blue-50 text-blue-700 rounded-full border border-blue-200/80">Operasional</span>
                            <span class="text-xs text-stone-500">Malang, Jawa Timur • Full-time</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Quality Control & Fulfillment Specialist') }}</h3>
                        <p class="text-xs text-stone-600 max-w-2xl">
                            {{ __('Melakukan inspeksi detail terhadap kualitas bahan dan jahitan pakaian impor sebelum pengemasan dan berkoordinasi dengan kurir logistik.') }}
                        </p>
                    </div>
                    <a href="mailto:halo@ymwwardrobe.id?subject=[Lamaran]%20Quality%20Control%20Specialist%20-%20Nama"
                       class="px-5 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shrink-0 text-center">
                        {{ __('Lamar Sekarang') }}
                    </a>
                </div>

                <!-- Position 3 -->
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#8B5E3C]/50 transition-all shadow-xs">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-semibold tracking-wider uppercase px-2.5 py-0.5 bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200/80">Layanan</span>
                            <span class="text-xs text-stone-500">Malang, Jawa Timur • Full-time / Shift</span>
                        </div>
                        <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Customer Experience & E-commerce Officer') }}</h3>
                        <p class="text-xs text-stone-600 max-w-2xl">
                            {{ __('Membantu pelanggan dalam pemilihan produk, konsultasi ukuran via WhatsApp/DM, dan menangani proses checkout hingga purna jual.') }}
                        </p>
                    </div>
                    <a href="mailto:halo@ymwwardrobe.id?subject=[Lamaran]%20Customer%20Experience%20Officer%20-%20Nama"
                       class="px-5 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shrink-0 text-center">
                        {{ __('Lamar Sekarang') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- How to Apply Card -->
        <div class="bg-[#FAF8F5] p-8 sm:p-10 rounded-3xl border border-stone-200/80 text-center space-y-4 max-w-2xl mx-auto">
            <h3 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Belum Menemukan Posisi yang Cocok?') }}</h3>
            <p class="text-xs sm:text-sm text-stone-600">
                {{ __('Kami selalu terbuka untuk talenta-talenta luar biasa. Kirimkan CV dan portofolio singkat Anda ke email kami dengan subjek') }} <strong class="text-stone-800">[Open Application] - Nama Anda</strong>.
            </p>
            <div class="pt-2">
                <a href="mailto:halo@ymwwardrobe.id?subject=[Open%20Application]%20-%20Nama" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('Kirim Email Lamaran ke halo@ymwwardrobe.id') }}
                </a>
            </div>
        </div>
    </div>
@endsection
