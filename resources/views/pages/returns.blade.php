@extends('layouts.app')

@section('title', __('Return & Exchange') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-16 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('LAYANAN PELANGGAN') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 leading-tight">
                {{ __('Return & Exchange') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Kepuasan dan kenyamanan Anda adalah prioritas kami. Kami menyediakan garansi penukaran ukuran dan pengembalian produk dengan proses yang mudah dan transparan.') }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        <!-- 2 Highlight Cards: Size Exchange & Faulty Product -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Size Exchange -->
            <div class="bg-white p-8 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/40 transition-all shadow-xs space-y-4">
                <div class="w-12 h-12 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <h3 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Penukaran Ukuran (Size Exchange)') }}</h3>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    {{ __('Pakaian kekecilan atau kebesaran? Anda dapat menukarkan ukuran produk yang sama dalam kurun waktu 7 hari sejak pesanan diterima, selama stok ukuran pengganti masih tersedia.') }}
                </p>
                <div class="pt-2 text-xs text-stone-500 space-y-1">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('Maksimal klaim 7 hari kalender') }}
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('Ongkir pengembalian ditanggung pembeli') }}
                    </p>
                </div>
            </div>

            <!-- Faulty / Wrong Product -->
            <div class="bg-white p-8 rounded-2xl border border-stone-200/80 hover:border-[#8B5E3C]/40 transition-all shadow-xs space-y-4">
                <div class="w-12 h-12 rounded-xl bg-[#FAF8F5] border border-stone-200/80 flex items-center justify-center text-[#8B5E3C]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Garansi 100% Produk Cacat / Salah Kirim') }}</h3>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    {{ __('Jika menerima barang yang cacat produksi, noda permanen, atau tidak sesuai pesanan, kami akan mengganti dengan unit baru atau refund 100% termasuk seluruh biaya ongkos kirim.') }}
                </p>
                <div class="pt-2 text-xs text-stone-500 space-y-1">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('Bebas biaya ongkir bolak-balik 100%') }}
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('Sertakan video unboxing saat paket pertama dibuka') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 4 Step Return Guide -->
        <div class="space-y-8">
            <div class="text-center max-w-xl mx-auto space-y-2">
                <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('CARA PENGAJUAN') }}</span>
                <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ __('4 Langkah Mudah Penukaran & Retur') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3 relative">
                    <span class="font-mono text-xs font-bold text-[#8B5E3C] bg-[#FAF8F5] px-2.5 py-1 rounded-md border border-stone-200/60 inline-block">Langkah 01</span>
                    <h4 class="font-semibold text-stone-900 text-sm">{{ __('Hubungi Tim CS') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Kontak kami via WhatsApp dengan menyertakan Nomor Pesanan, foto/video produk, dan alasan penukaran.') }}
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3 relative">
                    <span class="font-mono text-xs font-bold text-[#8B5E3C] bg-[#FAF8F5] px-2.5 py-1 rounded-md border border-stone-200/60 inline-block">Langkah 02</span>
                    <h4 class="font-semibold text-stone-900 text-sm">{{ __('Verifikasi Klaim') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Tim kami akan memverifikasi kelayakan retur dalam 1x24 jam kerja dan memberikan alamat pengiriman gudang.') }}
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3 relative">
                    <span class="font-mono text-xs font-bold text-[#8B5E3C] bg-[#FAF8F5] px-2.5 py-1 rounded-md border border-stone-200/60 inline-block">Langkah 03</span>
                    <h4 class="font-semibold text-stone-900 text-sm">{{ __('Kirimkan Paket') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Kemas rapi pakaian beserta tag merek asli, lalu kirimkan menggunakan ekspedisi pilihan Anda dan kirimkan resi pengiriman.') }}
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/80 space-y-3 relative">
                    <span class="font-mono text-xs font-bold text-[#8B5E3C] bg-[#FAF8F5] px-2.5 py-1 rounded-md border border-stone-200/60 inline-block">Langkah 04</span>
                    <h4 class="font-semibold text-stone-900 text-sm">{{ __('Kirim Pengganti / Refund') }}</h4>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ __('Setelah produk kami terima dan lolos inspeksi QC, barang pengganti dikirim atau dana direfund dalam 1-2 hari kerja.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Terms & Conditions Checklist -->
        <div class="bg-[#FAF8F5] p-8 sm:p-10 rounded-2xl border border-stone-200/80 space-y-6">
            <h3 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Syarat & Ketentuan Pengembalian') }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm text-stone-600">
                <div class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                    <p>{{ __('Tag label merek masih terpasang utuh dan tidak rusak.') }}</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                    <p>{{ __('Pakaian belum pernah dicuci, disetrika, atau dipakai selain untuk mencoba ukuran.') }}</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                    <p>{{ __('Tidak ada noda parfum, makeup, deodoran, atau aroma asing pada produk.') }}</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-5 h-5 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                    <p>{{ __('Produk kategori sale diskon > 50% atau final clearance tidak dapat ditukar.') }}</p>
                </div>
            </div>
        </div>

        <!-- Direct WhatsApp Contact Card -->
        <div class="text-center bg-white p-8 sm:p-10 rounded-2xl border border-stone-200/80 shadow-xs space-y-4 max-w-xl mx-auto">
            <h3 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Butuh Bantuan Penukaran?') }}</h3>
            <p class="text-xs sm:text-sm text-stone-600">
                {{ __('Tim Customer Support kami siap membantu proses retur Anda dengan cepat dan ramah melalui WhatsApp.') }}
            </p>
            <a href="https://wa.me/6285963952243?text=Halo%20YMW%20Collection,%20saya%20ingin%20mengajukan%20retur%20atau%20penukaran%20pesanan." 
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                {{ __('Hubungi CS via WhatsApp') }}
            </a>
        </div>
    </div>
@endsection
