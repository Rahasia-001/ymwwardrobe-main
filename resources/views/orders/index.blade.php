@extends('layouts.app')

@section('title', __('Pesanan Saya') . ' - YMW Wardrobe')

@section('content')
    <!-- Breadcrumb & Page Header -->
    <section class="bg-[#FAF8F5] border-b border-stone-200 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('profile.edit') }}" class="hover:text-stone-900 transition-colors">{{ __('Profil Saya') }}</a>
                <span aria-hidden="true">/</span>
                <span class="font-medium text-stone-900">{{ __('Pesanan Saya') }}</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                        {{ __('Pesanan Saya') }}
                    </h1>
                    <p class="text-xs text-stone-500 mt-1.5">
                        {{ __('Pantau status pembayaran, unggah bukti transfer, lacak pengiriman, dan kelola riwayat belanja Anda.') }}
                    </p>
                </div>
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#7A5235] transition-colors shadow-xs shrink-0">
                    <span>{{ __('Belanja Lagi') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
        @php
            $statusTabs = [
                'all' => __('Semua'),
                'pending' => __('Menunggu Pembayaran'),
                'processing' => __('Sedang Dikemas'),
                'shipped' => __('Dalam Pengiriman'),
                'completed' => __('Selesai'),
                'cancelled' => __('Dibatalkan'),
            ];
        @endphp

        <!-- Status Navigation & Search Bar -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/90 shadow-xs space-y-4">
            <nav aria-label="{{ __('Filter Status Pesanan') }}" class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-medium scrollbar-none">
                @foreach ($statusTabs as $statusKey => $statusLabel)
                    @php $isCurrent = $currentStatus === $statusKey; @endphp
                    <a href="{{ route('orders.index', array_filter(['status' => $statusKey === 'all' ? null : $statusKey, 'q' => $search !== '' ? $search : null])) }}"
                       @if ($isCurrent) aria-current="page" @endif
                       class="relative px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center gap-2 border min-h-10 shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8B5E3C] {{ $isCurrent ? 'bg-stone-900 text-white border-stone-900 shadow-xs font-semibold underline decoration-[#D8A7A0] decoration-2 underline-offset-4' : 'bg-stone-50/70 text-stone-600 border-stone-200 hover:bg-stone-100 hover:text-stone-900' }}">
                        <span>{{ $statusLabel }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isCurrent ? 'bg-stone-700 text-white' : 'bg-white text-stone-600 border border-stone-200' }}">
                            {{ $statusCounts[$statusKey] ?? 0 }}
                        </span>
                    </a>
                @endforeach
            </nav>

            <search>
                <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col sm:flex-row gap-3">
                    @if ($currentStatus !== 'all')
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                    @endif
                    <div class="grow">
                        <label for="order-search-input" class="sr-only">{{ __('Cari nomor pesanan atau nama produk') }}</label>
                        <input type="search"
                               id="order-search-input"
                               name="q"
                               value="{{ $search }}"
                               autocorrect="off"
                               autocapitalize="none"
                               spellcheck="false"
                               placeholder="{{ __('Cari nomor pesanan (YMW-...) atau nama produk...') }}"
                               class="w-full px-4 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:border-[#8B5E3C]">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 min-h-10 bg-[#1C1917] hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                            {{ __('Cari Pesanan') }}
                        </button>
                        @if ($search !== '' || $currentStatus !== 'all')
                            <a href="{{ route('orders.index') }}"
                               class="px-4 py-2.5 min-h-10 inline-flex items-center justify-center rounded-xl border border-stone-300 text-stone-600 hover:bg-stone-100 text-xs font-medium transition-colors">
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>
                </form>
            </search>
        </div>

        <!-- Orders List -->
        @if ($orders->isEmpty())
            <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs p-10 text-center space-y-4">
                <div class="w-14 h-14 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto">
                    <svg class="w-7 h-7" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h2 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Belum ada pesanan pada kategori ini') }}</h2>
                    <p class="text-xs text-stone-500 max-w-md mx-auto">
                        {{ $search !== '' ? __('Tidak ditemukan pesanan yang cocok dengan pencarian Anda. Coba kata kunci lain atau reset filter.') : __('Temukan koleksi busana terbaru kami dan buat pesanan pertama Anda.') }}
                    </p>
                </div>
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#7A5235] transition-colors">
                    <span>{{ __('Jelajahi Koleksi') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @else
            <div class="space-y-5">
                @foreach ($orders as $order)
                    @php
                        $reviewedProductIds = $order->reviews->pluck('product_id')->all();
                    @endphp
                    <article class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
                        <!-- Card Header -->
                        <div class="px-5 py-4 bg-stone-50/70 border-b border-stone-200/80 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                <a href="{{ route('checkout.success', $order->order_number) }}"
                                   class="font-mono text-sm font-bold text-stone-900 hover:text-[#8B5E3C] transition-colors">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[11px] text-stone-500">
                                    {{ $order->created_at->format('d M Y, H:i') }} WIB
                                </span>
                                <span class="text-[11px] font-medium text-stone-600 px-2 py-0.5 rounded bg-white border border-stone-200">
                                    {{ __($order->payment_method_label) }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if ($order->isManualPaymentMethod() && $order->status === 'pending')
                                    @if ($order->payment_proof)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            {{ __('Bukti Terunggah') }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            {{ __('Menunggu Bukti Transfer') }}
                                        </span>
                                    @endif
                                @endif

                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold border {{ $order->status_badge_class }}">
                                    {{ __($order->status_label) }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Items -->
                        <div class="px-5 divide-y divide-stone-100">
                            @foreach ($order->items as $item)
                                @php
                                    $itemImage = $item->product?->image ?? asset('storage/products/aurelia-ruffle-peplum-blouse.jpg');
                                    $canReview = $order->status === 'completed' && $item->product && ! in_array($item->product_id, $reviewedProductIds, true);
                                @endphp
                                <div class="py-3.5 flex items-center gap-4">
                                    <img src="{{ $itemImage }}"
                                         alt="{{ $item->product?->name ?? __('Produk YMW') }}"
                                         loading="lazy"
                                         class="w-14 h-18 object-cover rounded-xl bg-stone-100 border border-stone-200/70 shrink-0">
                                    <div class="grow min-w-0">
                                        @if ($item->product)
                                            <a href="{{ route('product.show', $item->product->slug) }}" class="text-xs sm:text-sm font-semibold text-stone-900 hover:text-[#8B5E3C] transition-colors block truncate">
                                                {{ $item->product->name }}
                                            </a>
                                        @else
                                            <span class="text-xs sm:text-sm font-semibold text-stone-700 block truncate">{{ __('Produk Tidak Tersedia') }}</span>
                                        @endif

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

                                        <p class="text-[11px] text-stone-500 mt-1">
                                            {{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="text-right shrink-0 space-y-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-stone-900 block">
                                            {{ $item->formatted_subtotal }}
                                        </span>
                                        @if ($canReview)
                                            <a href="{{ route('product.show', $item->product->slug) }}#ulasan-pembeli"
                                               class="inline-block px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-[#8B5E3C] border border-amber-200 rounded-lg text-[10px] font-semibold transition-colors">
                                                {{ __('Beri Ulasan') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Card Footer -->
                        <div class="px-5 py-4 bg-stone-50/50 border-t border-stone-200/80 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="text-xs space-y-1">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                    <span class="text-stone-500">{{ __('Total Pembayaran:') }}</span>
                                    <strong class="font-serif-brand text-base text-[#8B5E3C]">{{ $order->formatted_total }}</strong>
                                    <span class="text-[11px] font-semibold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                                        ({{ $order->payment_status === 'paid' ? __('Lunas') : __('Belum Bayar') }})
                                    </span>
                                </div>
                                @if ($order->status === 'pending' && $order->payment_method !== 'cod' && ! $order->payment_proof && $order->payment_deadline)
                                    <p class="text-[11px] text-stone-500">
                                        {{ __('Batas waktu pembayaran:') }} <strong class="text-stone-700">{{ $order->payment_deadline->format('d M Y, H:i') }} WIB</strong>
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                @if ($order->canUploadPaymentProof())
                                    <a href="{{ route('checkout.success', $order->order_number) }}#payment-proof-section"
                                       class="inline-flex items-center justify-center px-4 py-2 min-h-10 bg-[#8B5E3C] hover:bg-[#7A5235] text-white text-xs font-semibold rounded-xl transition-colors shadow-2xs">
                                        {{ $order->payment_proof ? __('Lihat / Ganti Bukti') : __('Upload Bukti Bayar') }}
                                    </a>
                                @elseif ($order->status === 'pending' && $order->payment_method === 'midtrans')
                                    <a href="{{ route('checkout.success', $order->order_number) }}"
                                       class="inline-flex items-center justify-center px-4 py-2 min-h-10 bg-[#1C1917] hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors shadow-2xs">
                                        {{ __('Bayar Sekarang') }}
                                    </a>
                                @endif

                                @if ($order->canBeCompletedByCustomer())
                                    <form action="{{ route('orders.complete', $order->order_number) }}" method="POST"
                                          onsubmit="return confirm('{{ __('Konfirmasi bahwa pesanan sudah diterima dengan baik?') }}')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 min-h-10 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                                            {{ __('Pesanan Diterima') }}
                                        </button>
                                    </form>
                                @endif

                                @if ($order->canBeCancelledByCustomer())
                                    <form action="{{ route('orders.cancel', $order->order_number) }}" method="POST"
                                          onsubmit="return confirm('{{ __('Apakah Anda yakin ingin membatalkan pesanan ini?') }}')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 min-h-10 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                                            {{ __('Batalkan Pesanan') }}
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('checkout.success', $order->order_number) }}"
                                   class="inline-flex items-center justify-center px-4 py-2 min-h-10 bg-white hover:bg-stone-100 text-stone-800 border border-stone-300 text-xs font-semibold rounded-xl transition-colors">
                                    {{ __('Detail & Invoice') }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($orders->hasPages())
                <div class="pt-2">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
