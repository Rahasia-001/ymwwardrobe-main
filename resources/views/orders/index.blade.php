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
                        $reviewsByProduct = $order->reviews->keyBy('product_id');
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
                                    $existingReview = $item->product ? $reviewsByProduct->get($item->product_id) : null;
                                    $canReview = $order->status === 'completed' && $item->product && ! $existingReview;
                                    $canEditReview = $order->status === 'completed' && $item->product && $existingReview;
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

                                        @if ($existingReview)
                                            <div class="mt-2 inline-flex flex-wrap items-center gap-2 px-2.5 py-1 rounded-lg bg-stone-50 border border-stone-200/80 text-[11px]">
                                                <span class="text-amber-500 tracking-tight" aria-label="{{ __('Rating :rating dari 5', ['rating' => $existingReview->rating]) }}">
                                                    @for ($i = 1; $i <= 5; $i++)<span>{{ $i <= $existingReview->rating ? '★' : '☆' }}</span>@endfor
                                                </span>
                                                <span class="font-semibold text-emerald-700">{{ __('Sudah Diulas') }}</span>
                                                @if ($existingReview->comment)
                                                    <span class="text-stone-500 truncate max-w-xs">&ldquo;{{ $existingReview->comment }}&rdquo;</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="text-right shrink-0 space-y-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-stone-900 block">
                                            {{ $item->formatted_subtotal }}
                                        </span>
                                        @if ($canReview)
                                            <button type="button"
                                                    onclick="openReviewModal(this)"
                                                    data-mode="create"
                                                    data-action="{{ route('review.store', $item->product) }}"
                                                    data-order-id="{{ $order->id }}"
                                                    data-order-number="{{ $order->order_number }}"
                                                    data-product-name="{{ $item->product->name }}"
                                                    data-modal-title="{{ __('Tulis Ulasan') }}"
                                                    data-submit-label="{{ __('Kirim Ulasan') }}"
                                                    data-rating="5"
                                                    data-comment=""
                                                    class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-[#8B5E3C] border border-amber-200 rounded-lg text-[11px] font-semibold transition-colors cursor-pointer">
                                                {{ __('Beri Ulasan') }}
                                            </button>
                                        @elseif ($canEditReview)
                                            <button type="button"
                                                    onclick="openReviewModal(this)"
                                                    data-mode="edit"
                                                    data-action="{{ route('review.update', $existingReview) }}"
                                                    data-order-id="{{ $order->id }}"
                                                    data-order-number="{{ $order->order_number }}"
                                                    data-product-name="{{ $item->product->name }}"
                                                    data-modal-title="{{ __('Edit Ulasan') }}"
                                                    data-submit-label="{{ __('Simpan Perubahan') }}"
                                                    data-rating="{{ $existingReview->rating }}"
                                                    data-comment="{{ $existingReview->comment ?? '' }}"
                                                    class="inline-block px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-300 rounded-lg text-[11px] font-semibold transition-colors cursor-pointer">
                                                {{ __('Edit Ulasan') }}
                                            </button>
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

    <!-- Review Create / Edit Modal (Hanya dari Riwayat Pesanan) -->
    <div id="order-review-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="review-modal-title"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 bg-[#FAF8F5] border-b border-stone-200 flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 id="review-modal-title" class="font-serif-brand text-lg font-bold text-stone-900">
                        {{ __('Tulis Ulasan') }}
                    </h2>
                    <p id="review-modal-subtitle" class="text-xs text-stone-500 mt-0.5 truncate"></p>
                </div>
                <button type="button"
                        onclick="closeReviewModal()"
                        class="p-1.5 text-stone-400 hover:text-stone-700 hover:bg-stone-200/60 rounded-lg transition-colors cursor-pointer shrink-0"
                        aria-label="{{ __('Tutup') }}"
                        title="{{ __('Tutup') }}">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="order-review-form" method="POST" action="{{ old('review_action', '') }}" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="review-form-method" value="PUT" @if (old('review_mode', 'create') !== 'edit') disabled @endif>
                <input type="hidden" name="order_id" id="review-order-id" value="{{ old('order_id') }}">
                <input type="hidden" name="review_mode" id="review-mode-input" value="{{ old('review_mode', 'create') }}">
                <input type="hidden" name="review_action" id="review-action-input" value="{{ old('review_action') }}">
                <input type="hidden" name="review_product_name" id="review-product-name-input" value="{{ old('review_product_name') }}">
                <input type="hidden" name="review_order_number" id="review-order-number-input" value="{{ old('review_order_number') }}">
                <input type="hidden" name="review_modal_title" id="review-modal-title-input" value="{{ old('review_modal_title') }}">
                <input type="hidden" name="review_submit_label" id="review-submit-label-input" value="{{ old('review_submit_label') }}">

                @if ($errors->hasAny(['rating', 'comment', 'order_id']))
                    <div class="p-3 bg-red-50 border border-red-200 text-xs text-red-700 rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Rating *') }}</label>
                    <div class="flex items-center gap-1" id="order-star-rating-input" role="group" aria-label="{{ __('Rating *') }}">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    onclick="setOrderReviewRating({{ $i }})"
                                    aria-label="{{ __('Beri rating :rating bintang', ['rating' => $i]) }}"
                                    class="order-star-btn text-2xl transition-colors text-amber-400 hover:text-amber-400 cursor-pointer">
                                ★
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="order-review-rating-value" value="{{ old('rating', 5) }}">
                </div>

                <div>
                    <label for="order-review-comment-input" class="block text-xs font-semibold text-stone-700 mb-1">
                        {{ __('Komentar (Opsional)') }}
                    </label>
                    <textarea name="comment"
                              id="order-review-comment-input"
                              rows="4"
                              maxlength="1000"
                              placeholder="{{ __('Bagikan pengalamanmu menggunakan produk ini...') }}"
                              class="w-full px-3.5 py-2.5 text-xs bg-stone-50 border border-stone-300 rounded-xl focus:bg-white focus:outline-none focus:border-[#8B5E3C] transition-colors resize-none">{{ old('comment') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button"
                            onclick="closeReviewModal()"
                            class="px-4 py-2.5 bg-white hover:bg-stone-100 text-stone-700 border border-stone-300 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                        {{ __('Batal') }}
                    </button>
                    <button type="submit"
                            id="review-modal-submit-btn"
                            class="px-5 py-2.5 bg-[#8B5E3C] hover:bg-[#7A5235] text-white text-xs font-semibold rounded-xl transition-colors shadow-xs cursor-pointer">
                        {{ __('Kirim Ulasan') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function setOrderReviewRating(value) {
        const numericValue = Math.min(5, Math.max(1, Number(value) || 5));
        const input = document.getElementById('order-review-rating-value');
        if (input) input.value = numericValue;

        document.querySelectorAll('.order-star-btn').forEach((btn, index) => {
            btn.classList.toggle('text-amber-400', index < numericValue);
            btn.classList.toggle('text-stone-300', index >= numericValue);
        });
    }

    function openReviewModalWithData({ mode, action, orderId, orderNumber, productName, modalTitle, submitLabel, rating, comment }) {
        const modal = document.getElementById('order-review-modal');
        const form = document.getElementById('order-review-form');
        const methodInput = document.getElementById('review-form-method');
        const orderIdInput = document.getElementById('review-order-id');
        const modeInput = document.getElementById('review-mode-input');
        const actionInput = document.getElementById('review-action-input');
        const productNameInput = document.getElementById('review-product-name-input');
        const orderNumberInput = document.getElementById('review-order-number-input');
        const modalTitleInput = document.getElementById('review-modal-title-input');
        const submitLabelInput = document.getElementById('review-submit-label-input');
        const titleEl = document.getElementById('review-modal-title');
        const subtitleEl = document.getElementById('review-modal-subtitle');
        const commentEl = document.getElementById('order-review-comment-input');
        const submitBtn = document.getElementById('review-modal-submit-btn');

        if (!modal || !form) return;

        const isEdit = mode === 'edit';
        form.action = action;
        if (methodInput) {
            methodInput.disabled = !isEdit;
            methodInput.value = 'PUT';
        }
        if (orderIdInput) orderIdInput.value = orderId || '';
        if (modeInput) modeInput.value = mode || 'create';
        if (actionInput) actionInput.value = action || '';
        if (productNameInput) productNameInput.value = productName || '';
        if (orderNumberInput) orderNumberInput.value = orderNumber || '';
        if (modalTitleInput) modalTitleInput.value = modalTitle || '';
        if (submitLabelInput) submitLabelInput.value = submitLabel || '';
        if (titleEl && modalTitle) titleEl.textContent = modalTitle;
        if (subtitleEl) subtitleEl.textContent = [productName, orderNumber].filter(Boolean).join(' • ');
        if (commentEl) commentEl.value = comment ?? '';
        if (submitBtn && submitLabel) submitBtn.textContent = submitLabel;

        setOrderReviewRating(rating || 5);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function openReviewModal(button) {
        openReviewModalWithData({
            mode: button.dataset.mode || 'create',
            action: button.dataset.action || '',
            orderId: button.dataset.orderId || '',
            orderNumber: button.dataset.orderNumber || '',
            productName: button.dataset.productName || '',
            modalTitle: button.dataset.modalTitle || '',
            submitLabel: button.dataset.submitLabel || '',
            rating: Number(button.dataset.rating || 5),
            comment: button.dataset.comment || '',
        });
    }

    function closeReviewModal() {
        const modal = document.getElementById('order-review-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('order-review-modal');
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeReviewModal();
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeReviewModal();
            }
        });

        @if ($errors->hasAny(['rating', 'comment', 'order_id']) && old('review_action'))
            openReviewModalWithData({
                mode: @json(old('review_mode', 'create')),
                action: @json(old('review_action')),
                orderId: @json(old('order_id')),
                orderNumber: @json(old('review_order_number')),
                productName: @json(old('review_product_name')),
                modalTitle: @json(old('review_modal_title')),
                submitLabel: @json(old('review_submit_label')),
                rating: @json((int) old('rating', 5)),
                comment: @json(old('comment', '')),
            });
        @endif
    });
</script>
@endpush
