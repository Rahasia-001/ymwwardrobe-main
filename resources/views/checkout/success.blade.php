@extends('layouts.app')

@section('title', __('Pesanan Diterima - :number - YMW Wardrobe', ['number' => $order->order_number]))

@push('styles')
<style media="print">
    /* Sembunyikan Header & Footer Bawaan */
    header, footer, .notification-alert { display: none !important; }
    
    /* Sembunyikan Tombol Aksi */
    .print-hide { display: none !important; }

    /* Reset Background & Bayangan (Hemat Tinta) */
    body, main, section, div {
        background: transparent !important;
        box-shadow: none !important;
    }

    /* Penyesuaian Spasi & Margin agar pas 1 halaman */
    @page { margin: 1.5cm; }
    body { padding: 0 !important; margin: 0 !important; font-size: 12pt; }
    
    .print-border { border: 1px solid #e5e7eb !important; border-radius: 8px !important; }
    .print-no-border { border: none !important; }
    
    /* Atur layout ulang khusus cetak */
    .print-container { 
        max-width: 100% !important; 
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div id="receipt-capture-area" class="bg-[#FAF8F5] pb-4">
    <section class="bg-[#FAF8F5] border-b border-stone-200 py-10 print:py-4 print-no-border">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-3 print-container">
            <!-- Logo Khusus Tampil Saat Print/Download -->
            <div class="hidden print:block mb-6 capture-logo">
                <img src="/images/logo.png" alt="YMW Wardrobe" class="h-14 mx-auto object-contain" style="filter: grayscale(100%);">
            </div>

            <div class="w-16 h-16 {{ $order->status === 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }} rounded-full flex items-center justify-center mx-auto shadow-sm print-hide capture-hide">
                @if ($order->status === 'cancelled')
                    <svg class="w-8 h-8" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @else
                    <svg class="w-8 h-8" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @endif
            </div>
            <span class="text-xs uppercase tracking-widest font-bold text-[#8B5E3C] block print-hide capture-hide">
                {{ $order->status === 'cancelled' ? __('STATUS PESANAN') : __('TERIMA KASIH ATAS PESANAN KAMU') }}
            </span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl font-bold text-stone-900 print:text-2xl print:mb-2 capture-text-lg">
                {{ $order->status === 'cancelled' ? __('Pesanan Dibatalkan') : __('Pesanan Berhasil Dibuat!') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-lg mx-auto print:text-base">
                {{ __('Nomor Pesanan:') }} <strong class="text-stone-900 font-mono text-base px-2 py-0.5 bg-white border border-stone-200 rounded print-no-border">{{ $order->order_number }}</strong>
            </p>
            <div class="pt-1 print-hide capture-hide">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $order->status_badge_class }}">
                    {{ __($order->status_label) }}
                </span>
            </div>
        </div>
    </section>

    <section class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6 print:py-4 print-container print:space-y-4">

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl flex items-center justify-between shadow-xs print-hide">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-xs font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-base font-bold p-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 bg-blue-50 border border-blue-200 text-blue-900 rounded-2xl flex items-center justify-between shadow-xs print-hide">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-xs font-semibold">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-800 text-base font-bold p-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl flex items-center justify-between shadow-xs print-hide" role="alert">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-xs font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-base font-bold p-1 cursor-pointer" aria-label="{{ __('Tutup') }}">&times;</button>
            </div>
        @endif

        @if ($order->status === 'cancelled')
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl text-xs space-y-1 shadow-xs print-hide capture-hide" role="alert">
                <p class="font-bold text-rose-800">{{ __('Pesanan Ini Telah Dibatalkan') }}</p>
                <p class="text-rose-700">
                    {{ __('Pesanan berstatus dibatalkan sehingga tidak dapat lagi diproses atau menerima unggahan bukti pembayaran. Stok produk telah dikembalikan ke katalog.') }}
                </p>
            </div>
        @endif

        <!-- 1. Card Instruksi Pembayaran -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200/90 shadow-sm space-y-6 print:p-0 print-no-border print:space-y-3">
            <div class="flex items-center justify-between pb-4 border-b border-stone-100 print:pb-2 print:border-black">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-[#8B5E3C] block mb-0.5">{{ __('Metode & Tagihan') }}</span>
                    <h2 class="text-base font-bold text-stone-900 print:text-lg">{{ __('Instruksi Pembayaran') }}</h2>
                    <p class="text-xs text-stone-500 print-hide capture-hide">{{ __('Selesaikan transaksi kamu sebelum 1 × 24 jam') }}</p>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-stone-400 font-medium block print:text-sm uppercase tracking-wider">{{ __('Total Tagihan') }}</span>
                    <span class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900 print:text-black">{{ $order->formatted_total }}</span>
                </div>
            </div>

            @if ($order->payment_method === 'midtrans')
                <div class="p-5 sm:p-6 bg-gradient-to-b from-[#FAF8F5] to-white rounded-2xl border border-stone-200/90 space-y-5 print:p-3 print:border-black print-border">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-200/70">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#8B5E3C]"></span>
                            <span class="text-xs font-bold text-stone-900 uppercase tracking-wider print:text-sm">{{ __('Midtrans Payment Gateway') }}</span>
                            <span class="text-[10px] bg-emerald-100 text-emerald-800 font-semibold px-2 py-0.5 rounded-full print-hide capture-hide">{{ __('Sandbox Demo') }}</span>
                        </div>
                        @if ($order->payment_status === 'paid')
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-3 py-1 rounded-full">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ __('Lunas') }}</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200/80 px-3 py-1 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>{{ __('Menunggu Pembayaran') }}</span>
                            </span>
                        @endif
                    </div>

                    @if ($order->payment_status === 'paid')
                        <div class="p-5 bg-emerald-50/70 border border-emerald-200/80 rounded-2xl text-xs text-emerald-950 space-y-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 shadow-xs">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-emerald-900">{{ __('Pembayaran Berhasil Diverifikasi!') }}</h4>
                                    <p class="text-xs text-emerald-700 leading-relaxed">{{ __('Pesanan kamu sudah otomatis diteruskan ke tim gudang untuk segera dikemas dan dikirim.') }}</p>
                                </div>
                            </div>
                            @if ($order->midtrans_payment_type)
                                <div class="pt-2 border-t border-emerald-200/60 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-emerald-800">
                                    <span>{{ __('Metode:') }} <strong class="uppercase font-mono">{{ $order->midtrans_payment_type }}</strong></span>
                                    @if ($order->midtrans_transaction_id)
                                        <span>{{ __('ID Transaksi:') }} <strong class="font-mono">{{ $order->midtrans_transaction_id }}</strong></span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="space-y-3">
                            <p class="text-xs text-stone-600 leading-relaxed">
                                {{ __('Selesaikan transaksi menggunakan Midtrans Snap Popup. Tersedia opsi pembayaran lengkap:') }}
                            </p>

                            <!-- Supported Payment Badges -->
                            <div class="flex flex-wrap gap-1.5 pt-0.5 print-hide capture-hide">
                                <span class="px-2.5 py-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-semibold rounded-md shadow-2xs">QRIS (GoPay/Shopee/OVO)</span>
                                <span class="px-2.5 py-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-semibold rounded-md shadow-2xs">BCA Virtual Account</span>
                                <span class="px-2.5 py-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-semibold rounded-md shadow-2xs">Mandiri Bill</span>
                                <span class="px-2.5 py-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-semibold rounded-md shadow-2xs">BNI / BRI / Permata</span>
                                <span class="px-2.5 py-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-semibold rounded-md shadow-2xs">Kartu Kredit</span>
                            </div>
                        </div>

                        @if ($order->snap_token)
                            <div class="pt-2 flex flex-col sm:flex-row gap-3 print-hide capture-hide">
                                <button type="button" id="pay-button" onclick="payWithMidtrans()"
                                        class="flex-1 py-3.5 px-6 bg-[#1C1917] hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-all shadow-sm hover:shadow active:scale-[0.99] flex items-center justify-center space-x-2.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span>{{ __('Bayar Sekarang via Midtrans') }}</span>
                                    <span>&rarr;</span>
                                </button>
                                <a href="{{ route('checkout.check-status', $order->order_number) }}"
                                   class="py-3.5 px-5 bg-white border border-stone-300 hover:border-stone-400 hover:bg-stone-50 text-stone-700 text-xs font-semibold rounded-xl transition-colors shadow-2xs flex items-center justify-center space-x-2 cursor-pointer"
                                   title="{{ __('Periksa status pembayaran terkini dari Midtrans') }}">
                                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>{{ __('Cek Status') }}</span>
                                </a>
                            </div>
                        @else
                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 space-y-1">
                                <p class="font-bold">{{ __('Kunci Midtrans Belum Terhubung!') }}</p>
                                <p class="text-[11px] text-amber-700">
                                    {{ __('Konfigurasi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env diperlukan untuk memuat popup pembayaran.') }}
                                </p>
                            </div>
                        @endif
                    @endif
                </div>
            @elseif ($order->payment_method === 'transfer_bca')
                <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200 space-y-3 print:p-3 print:border-black print-border">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-stone-800 print:text-sm">{{ __('Bank Central Asia (BCA)') }}</span>
                        <span class="text-[10px] bg-blue-100 text-blue-800 font-semibold px-2 py-0.5 rounded print-hide capture-hide">{{ __('Manual Transfer') }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <div>
                            <span class="text-[11px] text-stone-500 block print:text-xs">{{ __('Nomor Rekening:') }}</span>
                            <span class="font-mono text-base font-bold text-stone-900 print:text-lg" id="bank-acc-bca">123-456-7890</span>
                            <span class="text-xs text-stone-600 block">{{ __('a/n PT YMW Wardrobe Indonesia') }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('1234567890'); alert('{{ __('Nomor rekening BCA disalin!') }}')"
                                class="px-3.5 py-1.5 text-xs font-semibold bg-white border border-stone-300 rounded-lg hover:bg-stone-100 transition-colors shadow-2xs print-hide capture-hide cursor-pointer">
                            {{ __('Salin No. Rek') }}
                        </button>
                    </div>
                </div>
            @elseif ($order->payment_method === 'transfer_mandiri')
                <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200 space-y-3 print:p-3 print:border-black print-border">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-stone-800 print:text-sm">{{ __('Bank Mandiri') }}</span>
                        <span class="text-[10px] bg-blue-100 text-blue-800 font-semibold px-2 py-0.5 rounded print-hide capture-hide">{{ __('Manual Transfer') }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <div>
                            <span class="text-[11px] text-stone-500 block print:text-xs">{{ __('Nomor Rekening:') }}</span>
                            <span class="font-mono text-base font-bold text-stone-900 print:text-lg" id="bank-acc-mandiri">098-765-4321</span>
                            <span class="text-xs text-stone-600 block">{{ __('a/n PT YMW Wardrobe Indonesia') }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('0987654321'); alert('{{ __('Nomor rekening Mandiri disalin!') }}')"
                                class="px-3.5 py-1.5 text-xs font-semibold bg-white border border-stone-300 rounded-lg hover:bg-stone-100 transition-colors shadow-2xs print-hide capture-hide cursor-pointer">
                            {{ __('Salin No. Rek') }}
                        </button>
                    </div>
                </div>
            @elseif ($order->payment_method === 'qris')
                <div class="p-5 bg-stone-50 rounded-2xl border border-stone-200 text-center space-y-3 print:p-3 print:border-black print-border">
                    <span class="text-xs font-bold text-stone-800 block print:text-sm">{{ __('QRIS Standar Nasional') }}</span>
                    <div class="w-40 h-40 mx-auto bg-white border border-stone-300 rounded-xl p-2 flex items-center justify-center shadow-xs print-border" id="qrcode-container">
                        <!-- QR Code akan di-generate via QRCode.js -->
                    </div>
                    <p class="text-[11px] text-stone-500 print-hide capture-hide">
                        {{ __('Scan menggunakan aplikasi m-Banking (BCA, Mandiri, BRI, BNI) atau e-Wallet (GoPay, OVO, ShopeePay, DANA).') }}
                    </p>
                </div>
            @else
                <div class="p-5 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs space-y-1 print:p-3 print:border-black print-border">
                    <span class="font-bold block print:text-sm">{{ __('Metode Bayar di Tempat (COD)') }}</span>
                    <p class="text-stone-700">{{ __('Harap siapkan uang tunai sebesar') }} <strong>{{ $order->formatted_total }}</strong> {{ __('saat kurir tiba.') }}</p>
                </div>
            @endif

            @if ($order->isManualPaymentMethod())
                <!-- Upload Bukti Transfer / QRIS Statis -->
                <div id="payment-proof-section" class="p-5 sm:p-6 bg-[#FAF8F5] rounded-2xl border border-stone-200/90 space-y-4 print-hide capture-hide">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-bold text-stone-900 uppercase tracking-wider">{{ __('Unggah Bukti Pembayaran') }}</h3>
                            @if ($order->status === 'pending' && $order->payment_deadline && ! $order->payment_proof)
                                <p class="text-[11px] text-amber-800 mt-0.5">
                                    {{ __('Batas pembayaran sebelum pembatalan otomatis:') }}
                                    <strong class="font-semibold">{{ $order->payment_deadline->format('d M Y, H:i') }} WIB</strong>
                                </p>
                            @endif
                        </div>

                        @if ($order->payment_proof)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $order->payment_status === 'paid' ? __('Pembayaran Terverifikasi') : __('Bukti Terunggah — Menunggu Verifikasi') }}</span>
                            </span>
                        @endif
                    </div>

                    @if ($order->payment_proof && auth()->check() && ((int) auth()->id() === (int) $order->user_id || auth()->user()->isAdmin()))
                        @php
                            $proofUrl = \Illuminate\Support\Str::startsWith($order->payment_proof, ['http://', 'https://'])
                                ? $order->payment_proof
                                : route('orders.payment-proof.preview', $order->order_number);
                        @endphp
                        <div class="flex items-center gap-4 p-3 bg-white rounded-xl border border-stone-200">
                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="shrink-0">
                                <img src="{{ $proofUrl }}" alt="{{ __('Pratinjau bukti pembayaran :number', ['number' => $order->order_number]) }}" class="w-16 h-16 object-cover rounded-lg border border-stone-200 bg-stone-100">
                            </a>
                            <div class="text-xs space-y-1 min-w-0">
                                <p class="font-semibold text-stone-900">{{ __('Bukti pembayaran Anda telah tersimpan.') }}</p>
                                <p class="text-[11px] text-stone-500">
                                    {{ $order->payment_status === 'paid' ? __('Pembayaran Anda telah dikonfirmasi oleh tim kami.') : __('Tim admin kami akan segera memeriksa bukti transfer ini.') }}
                                </p>
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="inline-block text-[11px] font-semibold text-[#8B5E3C] hover:underline">
                                    {{ __('Lihat Ukuran Penuh') }} &rarr;
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($order->canUploadPaymentProof())
                        @auth
                            @if ((int) auth()->id() === (int) $order->user_id || auth()->user()->isAdmin())
                                <form action="{{ route('orders.payment-proof.store', $order->order_number) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="space-y-3"
                                      onsubmit="return handleProofSubmit(this)">
                                    @csrf
                                    <div>
                                        <label for="payment_proof_input" class="block text-xs font-semibold text-stone-800 mb-1.5">
                                            {{ $order->payment_proof ? __('Ganti Foto Bukti Transfer') : __('Pilih Foto Bukti Transfer / QRIS') }}
                                            <span class="text-rose-600" aria-hidden="true">*</span>
                                        </label>
                                        <p id="payment-proof-help" class="text-[11px] text-stone-500 mb-2">
                                            {{ __('Format didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2MB.') }}
                                        </p>
                                        <input type="file"
                                               id="payment_proof_input"
                                               name="payment_proof"
                                               accept="image/jpeg,image/png,image/webp"
                                               required
                                               aria-describedby="payment-proof-help @error('payment_proof') payment-proof-error @enderror"
                                               @error('payment_proof') aria-invalid="true" @enderror
                                               onchange="previewPaymentProof(this)"
                                               class="block w-full text-xs text-stone-700 bg-white border border-stone-300 rounded-xl file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-[#8B5E3C] file:text-white hover:file:bg-[#7A5235] file:cursor-pointer cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C]">
                                        @error('payment_proof')
                                            <p id="payment-proof-error" class="mt-1.5 text-xs font-medium text-rose-600" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div id="payment-proof-preview-box" class="hidden p-3 bg-white rounded-xl border border-stone-200 flex items-center gap-3">
                                        <img id="payment-proof-preview-img" src="" alt="{{ __('Pratinjau file bukti pembayaran yang dipilih') }}" class="w-14 h-14 object-cover rounded-lg border border-stone-200">
                                        <div class="text-xs min-w-0">
                                            <p class="font-semibold text-stone-900">{{ __('Siap diunggah') }}</p>
                                            <p id="payment-proof-file-name" class="text-[11px] text-stone-500 truncate"></p>
                                        </div>
                                    </div>

                                    <button type="submit"
                                            id="btn-upload-proof"
                                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-11 bg-[#8B5E3C] hover:bg-[#7A5235] text-white text-xs font-bold rounded-xl transition-colors shadow-xs cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C]">
                                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>{{ $order->payment_proof ? __('Unggah Ulang Bukti Pembayaran') : __('Kirim Bukti Pembayaran') }}</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="p-3.5 bg-white rounded-xl border border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <span class="text-stone-600">{{ __('Silakan masuk ke akun Anda untuk mengunggah bukti pembayaran.') }}</span>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#1C1917] text-white text-xs font-semibold rounded-lg hover:bg-stone-800 transition-colors shrink-0">
                                    {{ __('Masuk ke Akun') }}
                                </a>
                            </div>
                        @endauth
                    @elseif ($order->status === 'cancelled')
                        <p class="text-xs text-rose-700">{{ __('Unggah bukti pembayaran ditutup karena pesanan telah dibatalkan.') }}</p>
                    @endif
                </div>
            @endif

            <!-- Auxiliary Actions: WhatsApp CS & Download Bukti -->
            <div class="pt-4 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-3 print-hide capture-hide">
                @php
                    $waText = urlencode("Halo Tim YMW Wardrobe, saya ingin konfirmasi pesanan dengan nomor: {$order->order_number} sebesar {$order->formatted_total}. Mohon bantu diproses ya! Ini bukti pesanan saya.");
                @endphp
                <a href="https://wa.me/6281333747662?text={{ $waText }}" target="_blank"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition-colors shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>{{ __('Bantuan WhatsApp CS') }}</span>
                </a>
                <button type="button" id="btn-download" onclick="downloadReceipt()" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-semibold transition-colors shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>{{ __('Download Bukti Invoice') }}</span>
                </button>
            </div>
        </div>

        <!-- 2. Rincian Pesanan & Pengiriman -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200/90 shadow-sm space-y-6 print:p-0 print-no-border print:space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-stone-100 print:pb-2 print:border-black">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-stone-400 block mb-0.5">{{ __('Rincian Belanja') }}</span>
                    <h3 class="font-serif-brand text-base font-bold text-stone-900 print:text-lg">
                        {{ __('Daftar Item & Pengiriman') }}
                    </h3>
                </div>
                <span class="text-xs text-stone-500 font-medium print:hidden">
                    {{ $order->items->sum('quantity') }} {{ __('item produk') }}
                </span>
            </div>

            <!-- Item List -->
            <div class="divide-y divide-stone-100 print:divide-black/20">
                @foreach ($order->items as $item)
                    <div class="py-3.5 flex items-center space-x-4 print:py-2">
                        <img src="{{ $item->product->image ?? asset('storage/products/aurelia-ruffle-peplum-blouse.jpg') }}" 
                             alt="{{ $item->product->name }}" crossorigin="anonymous"
                             class="w-14 h-18 object-cover rounded-xl bg-stone-100 flex-shrink-0 print-hide capture-hide border border-stone-200/60 shadow-2xs">
                        <div class="flex-grow min-w-0">
                            <span class="text-[10px] uppercase font-bold text-stone-400 block print:text-black print-hide capture-hide">{{ $item->product->category->name ?? 'Koleksi' }}</span>
                            <h4 class="text-xs font-semibold text-stone-900 truncate print:text-sm">{{ $item->product->name }}</h4>
                            @if ($item->color || $item->size)
                                <div class="flex flex-wrap gap-1.5 mt-1">
                                    @if ($item->color)
                                        <span class="px-2 py-0.5 bg-stone-100 text-stone-700 rounded text-[10px] font-medium">{{ $item->color }}</span>
                                    @endif
                                    @if ($item->size)
                                        <span class="px-2 py-0.5 bg-stone-100 text-stone-700 rounded text-[10px] font-medium">{{ __('Ukuran:') }} {{ $item->size }}</span>
                                    @endif
                                </div>
                            @endif
                            <p class="text-[11px] text-stone-500 mt-0.5 print:text-xs">
                                {{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="text-xs font-bold text-stone-900 print:text-black print:text-sm">{{ $item->formatted_subtotal }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Customer & Shipping Data -->
            <div class="p-4 sm:p-5 rounded-2xl bg-stone-50/80 border border-stone-200/70 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs print-hide capture-hide">
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-stone-400 font-bold block mb-1.5">{{ __('Informasi Penerima') }}</span>
                    <p class="font-bold text-stone-900 text-sm mb-0.5">{{ $order->user?->name ?? '-' }}</p>
                    <p class="text-stone-600">{{ $order->user?->email ?? '-' }}</p>
                    <p class="text-stone-600 font-mono text-[11px] mt-0.5">{{ $order->user?->phone ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-stone-400 font-bold block mb-1.5">{{ __('Tujuan Pengiriman') }}</span>
                    <p class="text-stone-700 leading-relaxed">{{ $order->shipping_address }}</p>
                    @if ($order->notes)
                        <div class="mt-2 pt-2 border-t border-stone-200/60">
                            <span class="text-[10px] text-stone-400 font-semibold block">{{ __('Catatan Khusus:') }}</span>
                            <p class="text-[11px] text-stone-600 italic">"{{ $order->notes }}"</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-3 print-hide capture-hide">
                @auth
                    <a href="{{ route('orders.index') }}"
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-white border border-stone-300 text-stone-800 text-xs font-semibold rounded-full hover:bg-stone-50 transition-all shadow-2xs">
                        <span>{{ __('Lihat Pesanan Saya') }}</span>
                    </a>
                @endauth
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center space-x-2 px-8 py-3 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-all shadow-sm active:scale-95">
                    <span>{{ __('Lanjut Belanja di Toko') }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
@if ($order->payment_method === 'midtrans')
<script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    function payWithMidtrans() {
        const snapToken = "{{ $order->snap_token }}";
        if (!snapToken) {
            alert("{{ __('Snap token belum siap. Silakan refresh halaman atau periksa konfigurasi Midtrans.') }}");
            return;
        }

        if (typeof window.snap === 'undefined' || typeof window.snap.pay !== 'function') {
            alert("{{ __('Midtrans Snap SDK gagal dimuat. Pastikan koneksi internet stabil.') }}");
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                window.location.href = "{{ route('checkout.check-status', $order->order_number) }}";
            },
            onPending: function(result) {
                window.location.href = "{{ route('checkout.check-status', $order->order_number) }}";
            },
            onError: function(result) {
                alert("{{ __('Pembayaran tidak berhasil diselesaikan. Silakan coba kembali.') }}");
                window.location.reload();
            },
            onClose: function() {
                // Pengguna menutup modal tanpa menyelesaikan pembayaran
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Otomatis buka jendela pembayaran Snap jika baru selesai checkout dan belum dibayar
        const isFreshCheckout = {{ session('success') ? 'true' : 'false' }};
        const isPaid = {{ $order->payment_status === 'paid' ? 'true' : 'false' }};
        const promptKey = 'ymw_snap_prompted_{{ $order->order_number }}';

        if (isFreshCheckout && !isPaid && !sessionStorage.getItem(promptKey)) {
            sessionStorage.setItem(promptKey, 'true');
            setTimeout(() => {
                if (typeof window.snap !== 'undefined' && typeof window.snap.pay === 'function') {
                    payWithMidtrans();
                }
            }, 500);
        }
    });
</script>
@endif
<script src="https://unpkg.com/html-to-image@1.11.11/dist/html-to-image.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Kosongkan keranjang belanja lokal setelah pesanan sukses diterbitkan
        if (window.YMW && typeof window.YMW.clearCart === 'function') {
            window.YMW.clearCart();
        } else {
            localStorage.removeItem('ymw_cart');
        }

        // Generate QR Code if it's QRIS method
        const qrcodeContainer = document.getElementById('qrcode-container');
        if (qrcodeContainer) {
            new QRCode(qrcodeContainer, {
                text: "YMW-PAY-{{ $order->order_number }}",
                width: 140,
                height: 140,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    });

    function previewPaymentProof(input) {
        const previewBox = document.getElementById('payment-proof-preview-box');
        const previewImg = document.getElementById('payment-proof-preview-img');
        const fileNameEl = document.getElementById('payment-proof-file-name');
        if (!input.files || !input.files[0]) {
            if (previewBox) previewBox.classList.add('hidden');
            return;
        }
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert('{{ __("Ukuran file bukti pembayaran maksimal 2MB.") }}');
            input.value = '';
            if (previewBox) previewBox.classList.add('hidden');
            return;
        }
        if (fileNameEl) fileNameEl.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function (e) {
            if (previewImg) previewImg.src = e.target.result;
            if (previewBox) previewBox.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function handleProofSubmit(form) {
        const btn = document.getElementById('btn-upload-proof');
        if (btn && form.checkValidity()) {
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-wait');
        }
        return true;
    }

    function downloadReceipt() {
        const btn = document.getElementById('btn-download');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="animate-pulse">Memproses...</span>';
        btn.disabled = true;

        const captureArea = document.getElementById('receipt-capture-area');
        
        // Sembunyikan elemen yang tidak perlu di screenshot (buttons, dsb)
        const hideEls = document.querySelectorAll('.capture-hide');
        hideEls.forEach(el => el.style.display = 'none');
        
        // Tampilkan logo khusus
        const logo = document.querySelector('.capture-logo');
        if(logo) {
            logo.classList.remove('hidden');
            logo.classList.add('block');
        }
        
        // Ambil screenshot
        htmlToImage.toPng(captureArea, {
            pixelRatio: 2,
            backgroundColor: '#FAF8F5',
            filter: function(element) {
                if (element.classList && element.classList.contains('capture-hide')) {
                    return false;
                }
                return true;
            }
        }).then(dataUrl => {
            // Kembalikan seperti semula
            hideEls.forEach(el => el.style.display = '');
            if(logo) {
                logo.classList.add('hidden');
                logo.classList.remove('block');
            }
            
            // Download fungsi
            try {
                let link = document.createElement('a');
                link.download = 'Bukti-Pesanan-{{ $order->order_number }}.png';
                link.href = dataUrl;
                link.click();
            } catch(e) {
                console.error("toDataURL error:", e);
                alert('Terjadi kesalahan saat membuat file gambar (kemungkinan kendala CORS/Tainted Canvas).');
            }

            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(err => {
            console.error("html-to-image error:", err);
            alert('Terjadi kesalahan saat mengunduh bukti pesanan: ' + (err.message || err));
            
            // Kembalikan state jika error
            hideEls.forEach(el => el.style.display = '');
            if(logo) {
                logo.classList.add('hidden');
                logo.classList.remove('block');
            }
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
@endpush
