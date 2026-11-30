@extends('layouts.app')

@section('title', __('FAQ') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-16 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('PUSAT BANTUAN') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 leading-tight">
                {{ __('Frequently Asked Questions') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Temukan jawaban cepat untuk berbagai pertanyaan seputar belanja, produk, pengiriman, dan layanan di YMW Wardrobe.') }}
            </p>
        </div>
    </section>

    <!-- FAQ Accordion Sections -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">
        
        <!-- Category 1: Pemesanan & Pembayaran -->
        <div class="space-y-4">
            <div class="flex items-center gap-3 pb-2 border-b border-stone-200">
                <span class="w-8 h-8 rounded-lg bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">01</span>
                <h2 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Pemesanan & Pembayaran') }}</h2>
            </div>

            <div class="space-y-3">
                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Bagaimana cara berbelanja di website YMW Wardrobe?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Pilih produk busana yang Anda sukai, tentukan ukuran serta warna, lalu klik tombol "+ Keranjang" atau "Beli Sekarang". Buka keranjang belanja di pojok kanan atas, klik "Checkout", lalu isi data alamat pengiriman dan pilih metode pembayaran yang diinginkan.') }}
                    </p>
                </details>

                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Metode pembayaran apa saja yang tersedia?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Kami mendukung Transfer Bank Manual (BCA, Mandiri, BNI, BRI), QRIS instan untuk seluruh e-wallet (GoPay, OVO, ShopeePay, DANA), Virtual Account terverifikasi, serta opsi Cash on Delivery (COD) untuk wilayah tertentu.') }}
                    </p>
                </details>

                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Apakah saya harus memiliki akun untuk melakukan pemesanan?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Tidak wajib. Anda dapat checkout langsung sebagai tamu (guest). Namun membuat akun memudahkan Anda untuk memantau status pesanan, menyimpan wishlist, dan mendapatkan penawaran eksklusif member.') }}
                    </p>
                </details>
            </div>
        </div>

        <!-- Category 2: Pengiriman & Ekspedisi -->
        <div class="space-y-4">
            <div class="flex items-center gap-3 pb-2 border-b border-stone-200">
                <span class="w-8 h-8 rounded-lg bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">02</span>
                <h2 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Pengiriman & Ekspedisi') }}</h2>
            </div>

            <div class="space-y-3">
                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Kapan pesanan saya akan dikirimkan?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Pesanan dengan pembayaran yang terverifikasi sebelum pukul 15:00 WIB (Senin - Sabtu) akan dikirimkan di hari yang sama. Pesanan setelah jam tersebut atau pada hari Minggu/libur nasional akan diproses pada hari kerja berikutnya.') }}
                    </p>
                </details>

                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Bagaimana cara melacak nomor resi pesanan saya?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Nomor resi otomatis dikirimkan via email atau WhatsApp begitu paket dipindai oleh kurir. Anda juga dapat memeriksa langsung melalui menu Lacak Pesanan (Track Order) di website dengan memasukkan nomor pesanan Anda.') }}
                    </p>
                </details>
            </div>
        </div>

        <!-- Category 3: Produk & Standar Mutu -->
        <div class="space-y-4">
            <div class="flex items-center gap-3 pb-2 border-b border-stone-200">
                <span class="w-8 h-8 rounded-lg bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center font-bold text-xs">03</span>
                <h2 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Produk & Standar Mutu') }}</h2>
            </div>

            <div class="space-y-3">
                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Apakah seluruh produk YMW Wardrobe ready stock?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Ya, 100% koleksi yang tertera di website ready stock dan siap dikirim dari warehouse kami di Malang, Jawa Timur. Kami bukan dropshipper atau jastip yang membutuhkan waktu tunggu berminggu-minggu.') }}
                    </p>
                </details>

                <details class="group bg-white rounded-xl border border-stone-200/80 p-5 open:border-[#8B5E3C]/50 transition-colors">
                    <summary class="flex justify-between items-center font-medium text-sm text-stone-900 cursor-pointer list-none select-none">
                        <span>{{ __('Bagaimana cara memilih ukuran busana yang tepat?') }}</span>
                        <span class="transition group-open:rotate-180 text-stone-400 group-hover:text-stone-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-stone-600 mt-3 pt-3 border-t border-stone-100 leading-relaxed">
                        {{ __('Setiap halaman produk dilengkapi rincian lingkar dada, panjang pakaian, dan material. Anda juga bisa membuka halaman Size Guide kami untuk tabel ukuran lengkap dan tips pengukuran tubuh.') }}
                    </p>
                </details>
            </div>
        </div>

        <!-- Still have questions card -->
        <div class="bg-[#FAF8F5] p-8 rounded-2xl border border-stone-200/80 text-center space-y-4">
            <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Masih Memiliki Pertanyaan Lain?') }}</h3>
            <p class="text-xs sm:text-sm text-stone-600 max-w-md mx-auto">
                {{ __('Jika Anda memiliki pertanyaan spesifik atau membutuhkan rekomendasi busana, jangan ragu untuk menghubungi tim kurasi kami.') }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <a href="https://wa.me/6285963952243" target="_blank" rel="noopener"
                   class="px-5 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors shadow-xs">
                    {{ __('Chat WhatsApp CS') }}
                </a>
                <a href="mailto:halo@ymwwardrobe.id"
                   class="px-5 py-2.5 bg-white border border-stone-300 text-stone-700 text-xs font-semibold rounded-full hover:bg-stone-50 transition-colors">
                    {{ __('Kirim Email') }}
                </a>
            </div>
        </div>
    </div>
@endsection
