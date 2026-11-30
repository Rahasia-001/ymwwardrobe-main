@extends('layouts.app')

@section('title', __('Checkout Pesanan - YMW Wardrobe'))

@section('content')

    <!-- Header Breadcrumb -->
    <section class="bg-[#FAF8F5] border-b border-stone-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-xs text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">{{ __('Beranda') }}</a>
                <span>/</span>
                <a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors">{{ __('Shop') }}</a>
                <span>/</span>
                <span class="font-medium text-stone-900">{{ __('Checkout') }}</span>
            </nav>
            <h1 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                {{ __('Selesaikan Pesanan Kamu') }}
            </h1>
        </div>
    </section>

    <!-- Main Checkout Container -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-xs text-red-700 rounded-xl relative shadow-xs notification-alert">
                <button type="button" 
                        onclick="this.closest('.notification-alert').remove()" 
                        class="absolute top-3 right-3 text-red-400 hover:text-red-700 p-1 rounded-lg transition-colors cursor-pointer"
                        aria-label="Tutup" 
                        title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <p class="font-bold text-red-800 mb-1.5">{{ __('Terjadi kesalahan dalam pengisian formulir:') }}</p>
                <ul class="list-disc list-inside space-y-1 pr-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" onsubmit="return handleCheckoutSubmit(event)">
            @csrf

            <!-- Hidden input to store serialized cart items from localStorage -->
            <input type="hidden" name="cart_data" id="hidden-cart-data" value="">
            <input type="hidden" name="shipping_cost" id="hidden-shipping-cost" value="0">
            <input type="hidden" name="courier_service" id="hidden-courier-service" value="Lokal Malang Raya">
            <input type="hidden" name="city_id" id="hidden-city-id" value="256">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- LEFT COLUMN: Formulir Pembeli, Alamat & Kurir (7/12) -->
                <div class="lg:col-span-7 space-y-8">

                    <!-- 1. Akun & Kontak Pelanggan -->
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <div class="flex items-center space-x-2">
                                <span class="w-6 h-6 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center">1</span>
                                <h2 class="text-sm font-bold text-stone-900">{{ __('Informasi Pelanggan') }}</h2>
                            </div>
                            <span class="text-xs text-stone-500">
                                {{ __('Login sebagai') }} <strong class="text-stone-800">{{ $user->name }}</strong>
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Nama Lengkap') }}</label>
                                <input type="text" readonly value="{{ $user->name }}"
                                       class="w-full px-3.5 py-2.5 text-xs bg-stone-100 text-stone-700 border border-stone-200 rounded-lg cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Alamat Email') }}</label>
                                <input type="email" readonly value="{{ $user->email }}"
                                       class="w-full px-3.5 py-2.5 text-xs bg-stone-100 text-stone-700 border border-stone-200 rounded-lg cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('No. WhatsApp / HP *') }}</label>
                                <input type="tel" name="phone" required value="{{ old('phone', $user->phone ?? '') }}"
                                       placeholder="08123456789"
                                       class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Alamat Pengiriman (Terintegrasi RajaOngkir) -->
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="flex items-center space-x-2 pb-3 border-b border-stone-100">
                            <span class="w-6 h-6 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="text-sm font-bold text-stone-900">{{ __('Alamat Pengiriman') }}</h2>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Alamat Lengkap (Jalan, RT/RW, No. Rumah) *') }}</label>
                                <textarea name="shipping_address" rows="3" required placeholder="{{ __('Contoh: Jl. Soekarno Hatta No. 45, Lowokwaru') }}"
                                          class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">{{ old('shipping_address', $user->address ?? '') }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Provinsi *') }}</label>
                                    <select id="shipping-province-select" name="province" onchange="handleProvinceChange(this)"
                                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                                        <option value="">{{ __('Pilih Provinsi...') }}</option>
                                        @foreach ($provinces ?? [] as $prov)
                                            <option value="{{ $prov['province_id'] }}" data-name="{{ $prov['province'] }}"
                                                {{ (string) ($prov['province_id'] ?? '') === '11' ? 'selected' : '' }}>
                                                {{ $prov['province'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Kota / Kabupaten *') }}</label>
                                    <select id="shipping-city-select" onchange="handleCityChange(this)"
                                            class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                                        <option value="256" data-name="Kota Malang" data-postal="65112" selected>Kota Malang</option>
                                    </select>
                                    <!-- Input text/hidden city agar selalu terkirim dan sinkron -->
                                    <input type="hidden" name="city" id="hidden-city-name" value="{{ old('city', $user->city ?? 'Kota Malang') }}">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('Kode Pos') }}</label>
                                    <input type="text" name="postal_code" id="shipping-postal-code" value="{{ old('postal_code', $user->postal_code ?? '65141') }}"
                                           placeholder="65141"
                                           class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Pilihan Layanan Kurir (Didukung RajaOngkir API) -->
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-stone-100">
                            <div class="flex items-center space-x-2">
                                <span class="w-6 h-6 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center">3</span>
                                <h2 class="text-sm font-bold text-stone-900">{{ __('Jasa Pengiriman') }}</h2>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span id="package-weight-badge" class="text-[11px] text-stone-600 bg-stone-100 border border-stone-200 px-2.5 py-0.5 rounded-full font-medium">
                                    {{ __('Berat:') }} <strong class="text-stone-900">1.000 gr</strong>
                                </span>
                                @if (! empty($isLiveRajaOngkir))
                                    <span class="inline-flex items-center space-x-1.5 text-[11px] text-emerald-800 font-semibold bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full" title="Terhubung live ke server RajaOngkir">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span>{{ __('RajaOngkir Live') }}</span>
                                    </span>
                                @else
                                    <span class="text-[11px] text-[#8B5E3C] font-semibold bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 rounded-full" title="Kalkulasi ongkir otomatis berbasis estimasi akurat">
                                        {{ __('Kalkulasi Otomatis') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Loading State Indicator -->
                        <div id="courier-loading" class="hidden py-4 text-center space-y-2">
                            <div class="inline-block animate-spin rounded-full h-5 w-5 border-2 border-stone-300 border-t-[#8B5E3C]"></div>
                            <p class="text-xs text-stone-500">{{ __('Menghitung tarif ongkos kirim resmi RajaOngkir...') }}</p>
                        </div>

                        <div class="space-y-2.5" id="courier-selection-group">
                            <!-- Kurir 1: Instant Malang -->
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-[#8B5E3C] bg-amber-50/40 cursor-pointer transition-colors courier-option">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="courier" value="instan_malang" data-cost="0" data-service="Lokal Malang Raya" checked onchange="updateShipping(this)"
                                           class="text-[#8B5E3C] focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-stone-900">{{ __('Kurir Lokal YMW (Wilayah Malang Raya)') }}</p>
                                        <p class="text-[11px] text-stone-500">{{ __('Estimasi 1 hari kerja • Gratis untuk area Malang & sekitarnya') }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-emerald-700">{{ __('GRATIS') }}</span>
                            </label>

                            <!-- Kurir 2: J&T Express -->
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white cursor-pointer transition-colors courier-option">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="courier" value="jnt_express" data-cost="15000" data-service="EZ / Reguler" onchange="updateShipping(this)"
                                           class="text-[#8B5E3C] focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-stone-900">{{ __('J&T Express (Reguler)') }}</p>
                                        <p class="text-[11px] text-stone-500">{{ __('Estimasi 2-3 hari kerja pengiriman nasional') }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-stone-800">Rp 15.000</span>
                            </label>

                            <!-- Kurir 3: SiCepat -->
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white cursor-pointer transition-colors courier-option">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="courier" value="sicepat_reg" data-cost="16000" data-service="REG" onchange="updateShipping(this)"
                                           class="text-[#8B5E3C] focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-stone-900">{{ __('SiCepat REG') }}</p>
                                        <p class="text-[11px] text-stone-500">{{ __('Estimasi 2-3 hari kerja pengiriman nasional') }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-stone-800">Rp 16.000</span>
                            </label>

                            <!-- Kurir 4: JNE Reguler -->
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white cursor-pointer transition-colors courier-option">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="courier" value="jne_reg" data-cost="18000" data-service="REG" onchange="updateShipping(this)"
                                           class="text-[#8B5E3C] focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-stone-900">{{ __('JNE Reguler') }}</p>
                                        <p class="text-[11px] text-stone-500">{{ __('Estimasi 2-4 hari kerja dengan asuransi pengiriman') }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-stone-800">Rp 18.000</span>
                            </label>
                        </div>
                    </div>

                    <!-- 4. Pilihan Metode Pembayaran -->
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="flex items-center space-x-2 pb-3 border-b border-stone-100">
                            <span class="w-6 h-6 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center">4</span>
                            <h2 class="text-sm font-bold text-stone-900">{{ __('Metode Pembayaran') }}</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Metode Utama: Midtrans Payment Gateway (Demo / Sandbox) -->
                            <label class="sm:col-span-2 p-4 rounded-xl border-2 border-stone-900 bg-amber-50/30 flex items-start space-x-3.5 cursor-pointer payment-option transition-all hover:bg-amber-50/50">
                                <input type="radio" name="payment_method" value="midtrans" checked class="mt-1 text-[#1C1917] focus:ring-0">
                                <div class="flex-grow space-y-1">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs font-bold text-stone-900 block">{{ __('Midtrans Payment Gateway') }}</span>
                                            <span class="text-[10px] font-bold bg-[#8B5E3C] text-white px-2 py-0.5 rounded-full uppercase tracking-wider">{{ __('Otomatis') }}</span>
                                        </div>
                                        <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                            {{ __('Demo / Sandbox') }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-stone-600 block">
                                        {{ __('QRIS (GoPay/OVO/ShopeePay/Dana), Virtual Account (BCA, Mandiri, BNI, BRI, Permata), Kartu Kredit & Indomaret/Alfamart.') }}
                                    </span>
                                </div>
                            </label>

                            <!-- Metode 1: BCA -->
                            <label class="p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white flex items-start space-x-3 cursor-pointer payment-option">
                                <input type="radio" name="payment_method" value="transfer_bca" class="mt-0.5 text-[#1C1917] focus:ring-0">
                                <div class="space-y-0.5">
                                    <span class="text-xs font-bold text-stone-900 block">{{ __('Transfer BCA Manual') }}</span>
                                    <span class="text-[11px] text-stone-500 block">{{ __('Konfirmasi manual via WhatsApp') }}</span>
                                </div>
                            </label>

                            <!-- Metode 2: Mandiri -->
                            <label class="p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white flex items-start space-x-3 cursor-pointer payment-option">
                                <input type="radio" name="payment_method" value="transfer_mandiri" class="mt-0.5 text-[#1C1917] focus:ring-0">
                                <div class="space-y-0.5">
                                    <span class="text-xs font-bold text-stone-900 block">{{ __('Transfer Mandiri Manual') }}</span>
                                    <span class="text-[11px] text-stone-500 block">{{ __('Konfirmasi manual via WhatsApp') }}</span>
                                </div>
                            </label>

                            <!-- Metode 3: QRIS -->
                            <label class="p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white flex items-start space-x-3 cursor-pointer payment-option">
                                <input type="radio" name="payment_method" value="qris" class="mt-0.5 text-[#1C1917] focus:ring-0">
                                <div class="space-y-0.5">
                                    <span class="text-xs font-bold text-stone-900 block">{{ __('QRIS Statis') }}</span>
                                    <span class="text-[11px] text-stone-500 block">{{ __('Scan QR barcode statis') }}</span>
                                </div>
                            </label>

                            <!-- Metode 4: COD -->
                            <label id="payment-option-cod" class="p-3.5 rounded-xl border border-stone-200 hover:border-stone-400 bg-white flex items-start space-x-3 cursor-pointer payment-option">
                                <input id="payment-cod-radio" type="radio" name="payment_method" value="cod" class="mt-0.5 text-[#1C1917] focus:ring-0">
                                <div class="space-y-0.5">
                                    <span class="text-xs font-bold text-stone-900 block">{{ __('Bayar di Tempat (COD)') }}</span>
                                    <span id="payment-cod-desc" class="text-[11px] text-stone-500 block">{{ __('Khusus alamat wilayah Malang Raya') }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- 5. Catatan Pesanan -->
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-2">
                        <label class="block text-xs font-semibold text-stone-700">{{ __('Catatan Khusus Pesanan (Opsional)') }}</label>
                        <input type="text" name="notes" placeholder="{{ __('Misal: \'Tolong beri kartu ucapan kado\' atau \'Titipkan di pos satpam\'') }}"
                               class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-lg focus:bg-white focus:outline-none focus:border-stone-800 transition-colors">
                    </div>

                </div>

                <!-- RIGHT COLUMN: Ringkasan Pesanan / Order Summary (5/12 cols, Sticky) -->
                <div class="lg:col-span-5 sticky top-24 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <h2 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Ringkasan Pesanan') }}</h2>
                            <span id="checkout-total-items-badge" class="text-xs text-stone-500">0 item</span>
                        </div>

                        <!-- Product Items List (Populated via JS from localStorage) -->
                        <div id="checkout-items-list" class="max-h-72 overflow-y-auto divide-y divide-stone-100 scrollbar-none pr-1">
                            <!-- JS will inject items here -->
                        </div>

                        <!-- Empty Cart Warning (if user opens checkout directly with empty cart) -->
                        <div id="checkout-empty-warning" class="hidden text-center py-8 space-y-3">
                            <p class="text-xs text-stone-500">{{ __('Keranjang kamu masih kosong.') }}</p>
                            <a href="{{ route('shop') }}" class="inline-block px-4 py-2 bg-stone-900 text-white text-xs rounded-full">
                                {{ __('Pilih Busana Sekarang') }}
                            </a>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="pt-3 border-t border-stone-100 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between text-stone-600">
                                <span>{{ __('Subtotal Produk') }}</span>
                                <span id="summary-subtotal" class="font-semibold text-stone-900">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between text-stone-600">
                                <span>{{ __('Biaya Pengiriman (Ongkir)') }}</span>
                                <span id="summary-shipping" class="font-semibold text-emerald-700">{{ __('GRATIS') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-stone-600">
                                <span>{{ __('Garansi & Biaya Layanan') }}</span>
                                <span class="font-semibold text-stone-900">Rp 0</span>
                            </div>

                            <div class="pt-3 border-t border-stone-200 flex items-center justify-between">
                                <span class="text-sm font-bold text-stone-900">{{ __('Total Pembayaran') }}</span>
                                <span id="summary-grand-total" class="font-serif-brand text-xl font-bold text-[#8B5E3C]">Rp 0</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="btn-submit-order"
                                class="w-full py-4 bg-[#8B5E3C] text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#7A5235] transition-all active:scale-[0.98] shadow-md flex items-center justify-center space-x-2">
                            <span>{{ __('Konfirmasi & Bayar Sekarang') }}</span>
                            <span>&rarr;</span>
                        </button>

                        <!-- Trust Seal -->
                        <div class="pt-2 text-center text-[10px] text-stone-400 space-y-1">
                            <p class="flex items-center justify-center space-x-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 1a9 9 0 100 18 9 9 0 000-18zm3.707 7.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ __('Transaksi Aman & Terverifikasi YMW Wardrobe') }}</span>
                            </p>
                            <p>{{ __('Garansi Penukaran Ukuran dalam 7 Hari Kerja') }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>

@endsection

@push('scripts')
<script>
    let currentShippingCost = 0;
    let currentSubtotal = 0;

    function formatRupiahHelper(num) {
        if (window.YMW && typeof window.YMW.formatRupiah === 'function') {
            return window.YMW.formatRupiah(num);
        }
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function getActiveCart() {
        if (window.YMW && Array.isArray(window.YMW.cart) && window.YMW.cart.length > 0) {
            return window.YMW.cart;
        }
        const saved = localStorage.getItem('ymw_cart');
        if (saved) {
            try {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) {
                    if (window.YMW) window.YMW.cart = parsed;
                    return parsed;
                }
            } catch(e) {}
        }
        return [];
    }

    function renderCheckoutPage() {
        const container = document.getElementById('checkout-items-list');
        const emptyWarning = document.getElementById('checkout-empty-warning');
        const hiddenCart = document.getElementById('hidden-cart-data');
        const totalItemsBadge = document.getElementById('checkout-total-items-badge');
        const submitBtn = document.getElementById('btn-submit-order');

        if (!container) return;

        const activeCart = getActiveCart();
        if (hiddenCart) hiddenCart.value = JSON.stringify(activeCart);

        const totalQty = activeCart.reduce((sum, i) => sum + (Number(i.qty) || 1), 0);
        if (totalItemsBadge) totalItemsBadge.textContent = `${totalQty} item`;

        if (activeCart.length === 0) {
            container.innerHTML = '';
            if (emptyWarning) emptyWarning.classList.remove('hidden');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
            updateTotals(0);
            return;
        }

        if (emptyWarning) emptyWarning.classList.add('hidden');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        currentSubtotal = activeCart.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 1)), 0);

        container.innerHTML = activeCart.map(item => {
            const safeImg = (window.YMW && typeof window.YMW.safeImageUrl === 'function')
                ? window.YMW.safeImageUrl(item.image)
                : (item.image && !String(item.image).includes('images.unsplash.com') ? item.image : '/storage/products/aurelia-ruffle-peplum-blouse.jpg');
            const escapeFn = (window.YMW && typeof window.YMW.escapeHtml === 'function')
                ? window.YMW.escapeHtml
                : (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            const colorBadge = item.color && item.color !== 'Default'
                ? `<span class="px-1.5 py-0.5 bg-stone-100 rounded text-[10px] text-stone-700 font-medium">${escapeFn(item.color)}</span>`
                : '';
            const sizeBadge = item.size
                ? `<span class="px-1.5 py-0.5 bg-stone-100 rounded text-[10px] text-stone-700 font-medium">${escapeFn(item.size)}</span>`
                : '';
            return `
            <div class="py-3 flex items-center space-x-3">
                <img src="${safeImg}" alt="${escapeFn(item.name)}" onerror="this.onerror=null;this.src='/storage/products/aurelia-ruffle-peplum-blouse.jpg';" class="w-14 h-18 object-cover rounded-lg bg-stone-100 shrink-0">
                <div class="grow min-w-0">
                    <span class="text-[10px] uppercase font-bold text-stone-400 block">${escapeFn(item.category || 'Koleksi')}</span>
                    <h4 class="text-xs font-semibold text-stone-900 truncate">${escapeFn(item.name)}</h4>
                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-stone-500 mt-1">
                        <span>${Number(item.qty) || 1} &times; ${formatRupiahHelper(item.price)}</span>
                        ${colorBadge}
                        ${sizeBadge}
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs font-bold text-[#8B5E3C]">${formatRupiahHelper((Number(item.price) || 0) * (Number(item.qty) || 1))}</span>
                </div>
            </div>
        `;}).join('');

        updateTotals(currentSubtotal);
    }

    function getPackageWeight() {
        const activeCart = getActiveCart();
        const totalQty = activeCart.reduce((sum, i) => sum + (Number(i.qty) || 1), 0);
        return Math.max(1000, totalQty * 250); // min 1kg, 250g per busana
    }

    function updateWeightBadge() {
        const weight = getPackageWeight();
        const weightBadge = document.getElementById('package-weight-badge');
        if (weightBadge) {
            const kg = (weight / 1000).toFixed(1).replace('.0', '');
            weightBadge.innerHTML = `{{ __('Berat:') }} <strong class="text-stone-900">${weight.toLocaleString('id-ID')} gr (${kg} kg)</strong>`;
        }
    }

    async function handleProvinceChange(provinceSelect) {
        const provinceId = provinceSelect.value;
        const citySelect = document.getElementById('shipping-city-select');
        if (!citySelect) return;

        citySelect.innerHTML = '<option value="">{{ __("Memuat kota/kabupaten...") }}</option>';
        citySelect.disabled = true;

        if (!provinceId) {
            citySelect.innerHTML = '<option value="">{{ __("Pilih Provinsi Terlebih Dahulu") }}</option>';
            return;
        }

        try {
            const res = await fetch(`{{ route('shipping.cities') }}?province_id=${encodeURIComponent(provinceId)}`);
            const json = await res.json();
            if (json.success && Array.isArray(json.data) && json.data.length > 0) {
                citySelect.innerHTML = json.data.map(c => {
                    const fullName = `${c.type || ''} ${c.city_name || ''}`.trim();
                    return `<option value="${c.city_id}" data-name="${fullName}" data-postal="${c.postal_code || ''}">${fullName}</option>`;
                }).join('');
                citySelect.disabled = false;
                handleCityChange(citySelect);
            } else {
                citySelect.innerHTML = '<option value="">{{ __("Gagal memuat kota") }}</option>';
            }
        } catch (e) {
            console.error('Error fetching cities:', e);
            citySelect.innerHTML = '<option value="256" data-name="Kota Malang" data-postal="65112">Kota Malang</option>';
            citySelect.disabled = false;
        }
    }

    const MALANG_RAYA_CITY_IDS = ['256', '255', '254'];

    function updateCodAvailability(cityId) {
        const codLabel = document.getElementById('payment-option-cod');
        const codRadio = document.getElementById('payment-cod-radio');
        const codDesc = document.getElementById('payment-cod-desc');
        if (!codLabel || !codRadio) return;

        const isMalangRaya = MALANG_RAYA_CITY_IDS.includes(String(cityId || ''));
        codRadio.disabled = !isMalangRaya;

        if (isMalangRaya) {
            codLabel.classList.remove('opacity-50', 'cursor-not-allowed');
            codLabel.classList.add('cursor-pointer');
            if (codDesc) codDesc.textContent = '{{ __('Khusus alamat wilayah Malang Raya') }}';
        } else {
            codLabel.classList.add('opacity-50', 'cursor-not-allowed');
            codLabel.classList.remove('cursor-pointer');
            if (codDesc) codDesc.textContent = '{{ __('Tidak tersedia untuk alamat di luar Malang Raya') }}';
            if (codRadio.checked) {
                codRadio.checked = false;
                const defaultRadio = document.querySelector('input[name="payment_method"][value="midtrans"]');
                if (defaultRadio) {
                    defaultRadio.checked = true;
                    defaultRadio.dispatchEvent(new Event('change'));
                }
            }
        }
    }

    function handleCityChange(citySelect) {
        const selectedOpt = citySelect.options[citySelect.selectedIndex];
        if (!selectedOpt) return;

        const cityId = selectedOpt.value;
        const cityName = selectedOpt.dataset.name || selectedOpt.text;
        const postal = selectedOpt.dataset.postal || '';

        const hiddenCityName = document.getElementById('hidden-city-name');
        if (hiddenCityName) hiddenCityName.value = cityName;

        const hiddenCityId = document.getElementById('hidden-city-id');
        if (hiddenCityId) hiddenCityId.value = cityId;

        const postalInput = document.getElementById('shipping-postal-code');
        if (postalInput && postal && !postalInput.value) {
            postalInput.value = postal;
        }

        updateCodAvailability(cityId);
        fetchShippingRates(cityId);
    }

    let fetchShippingAbortController = null;

    async function fetchShippingRates(cityId) {
        if (!cityId) return;

        const courierGroup = document.getElementById('courier-selection-group');
        const courierLoading = document.getElementById('courier-loading');
        const weight = getPackageWeight();

        updateWeightBadge();

        if (fetchShippingAbortController) {
            fetchShippingAbortController.abort();
        }
        fetchShippingAbortController = new AbortController();

        if (courierLoading) courierLoading.classList.remove('hidden');
        if (courierGroup) courierGroup.classList.add('opacity-40', 'pointer-events-none');

        try {
            const res = await fetch(`{{ route('shipping.calculate') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    destination_city_id: cityId,
                    weight: weight
                }),
                signal: fetchShippingAbortController.signal
            });

            const json = await res.json();
            if (json.success && Array.isArray(json.data) && json.data.length > 0) {
                renderCourierOptions(json.data);
            }
        } catch (e) {
            if (e.name !== 'AbortError') {
                console.error('Failed to calculate shipping:', e);
            }
        } finally {
            if (courierLoading) courierLoading.classList.add('hidden');
            if (courierGroup) courierGroup.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    function renderCourierOptions(services) {
        const courierGroup = document.getElementById('courier-selection-group');
        if (!courierGroup) return;

        const currentChecked = document.querySelector('input[name="courier"]:checked');
        const prevValue = currentChecked ? currentChecked.value : null;

        courierGroup.innerHTML = services.map((svc, idx) => {
            const isChecked = (prevValue && prevValue === svc.code) || (!prevValue && idx === 0);
            const borderClass = isChecked ? 'border-[#8B5E3C] bg-amber-50/40' : 'border-stone-200 hover:border-stone-400 bg-white';
            const costFormatted = svc.is_free ? '{{ __("GRATIS") }}' : (svc.formatted_cost || formatRupiahHelper(svc.cost));
            const costClass = svc.is_free ? 'text-xs font-bold text-emerald-700' : 'text-xs font-semibold text-stone-800';

            return `
            <label class="flex items-center justify-between p-3.5 rounded-xl border ${borderClass} cursor-pointer transition-colors courier-option">
                <div class="flex items-center space-x-3">
                    <input type="radio" name="courier" value="${svc.code}" data-cost="${svc.cost}" data-service="${svc.service || ''}"
                           ${isChecked ? 'checked' : ''} onchange="updateShipping(this)"
                           class="text-[#8B5E3C] focus:ring-0">
                    <div>
                        <p class="text-xs font-bold text-stone-900">${svc.name || svc.courier}</p>
                        <p class="text-[11px] text-stone-500">${svc.description || 'Estimasi pengiriman'}</p>
                    </div>
                </div>
                <span class="${costClass}">${costFormatted}</span>
            </label>
            `;
        }).join('');

        const newChecked = document.querySelector('input[name="courier"]:checked') || document.querySelector('input[name="courier"]');
        if (newChecked) {
            newChecked.checked = true;
            updateShipping(newChecked);
        }
    }

    function updateShipping(radio) {
        currentShippingCost = parseFloat(radio.dataset.cost) || 0;
        document.getElementById('hidden-shipping-cost').value = currentShippingCost;
        const serviceInput = document.getElementById('hidden-courier-service');
        if (serviceInput && radio.dataset.service) {
            serviceInput.value = radio.dataset.service;
        }

        // Visual border highlight on courier
        document.querySelectorAll('.courier-option').forEach(opt => {
            opt.classList.remove('border-[#8B5E3C]', 'bg-amber-50/40');
            opt.classList.add('border-stone-200', 'bg-white');
        });
        const parentLabel = radio.closest('.courier-option');
        if (parentLabel) {
            parentLabel.classList.remove('border-stone-200', 'bg-white');
            parentLabel.classList.add('border-[#8B5E3C]', 'bg-amber-50/40');
        }

        updateTotals(currentSubtotal);
    }

    function updateTotals(subtotal) {
        const subtotalEl = document.getElementById('summary-subtotal');
        const shippingEl = document.getElementById('summary-shipping');
        const grandTotalEl = document.getElementById('summary-grand-total');

        if (subtotalEl) subtotalEl.textContent = formatRupiahHelper(subtotal);

        if (shippingEl) {
            shippingEl.textContent = currentShippingCost === 0 ? '{{ __('GRATIS') }}' : formatRupiahHelper(currentShippingCost);
            shippingEl.className = currentShippingCost === 0 ? 'font-semibold text-emerald-700' : 'font-semibold text-stone-900';
        }

        const grandTotal = subtotal + currentShippingCost;
        if (grandTotalEl) grandTotalEl.textContent = formatRupiahHelper(grandTotal);
    }

    function handleCheckoutSubmit(e) {
        const activeCart = getActiveCart();
        if (activeCart.length === 0) {
            alert('{{ __('Keranjang belanja kamu masih kosong! Silakan pilih busana terlebih dahulu.') }}');
            if (e) e.preventDefault();
            return false;
        }
        document.getElementById('hidden-cart-data').value = JSON.stringify(activeCart);
        return true;
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCheckoutPage();
        updateWeightBadge();
        updateCodAvailability(document.getElementById('hidden-city-id')?.value || '256');

        // Muat daftar kota untuk provinsi awal (Jawa Timur) jika baru ada 1 pilihan
        const initialProv = document.getElementById('shipping-province-select');
        const citySelect = document.getElementById('shipping-city-select');
        if (initialProv && initialProv.value && citySelect && citySelect.options.length <= 1) {
            fetch(`{{ route('shipping.cities') }}?province_id=${encodeURIComponent(initialProv.value)}`)
                .then(res => res.json())
                .then(json => {
                    if (json.success && Array.isArray(json.data) && json.data.length > 0) {
                        const curVal = citySelect.value || '256';
                        citySelect.innerHTML = json.data.map(c => {
                            const fullName = `${c.type || ''} ${c.city_name || ''}`.trim();
                            const isSel = (String(c.city_id) === String(curVal)) ? 'selected' : '';
                            return `<option value="${c.city_id}" data-name="${fullName}" data-postal="${c.postal_code || ''}" ${isSel}>${fullName}</option>`;
                        }).join('');
                    }
                })
                .catch(() => {});
        }

        // Payment option border highlight listener
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('border-2', 'border-stone-800', 'border-stone-900', 'bg-amber-50/30', 'bg-amber-50/50');
                    opt.classList.add('border', 'border-stone-200', 'bg-white');
                });
                this.closest('.payment-option').classList.remove('border', 'border-stone-200', 'bg-white');
                this.closest('.payment-option').classList.add('border-2', 'border-stone-900', 'bg-amber-50/30');
            });
        });
    });
</script>
@endpush
