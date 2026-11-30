@extends('layouts.app')

@section('title', __('Track Order') . ' - YMW Wardrobe')

@section('content')
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#FAF8F5] via-[#ECE5DD]/40 to-[#FAF8F5] py-16 border-b border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-3">
            <span class="text-[11px] tracking-widest uppercase font-bold text-[#8B5E3C] block">{{ __('STATUS PENGIRIMAN') }}</span>
            <h1 class="font-serif-brand text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 leading-tight">
                {{ __('Track Your Order') }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed pt-1">
                {{ __('Pantau progres pesanan pakaian Anda secara langsung mulai dari verifikasi pembayaran, pengemasan QC, hingga pengantaran kurir.') }}
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-10">
        
        <!-- Search Form Card -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/80 shadow-xs">
            <form action="{{ route('track-order') }}" method="GET" class="space-y-4">
                <label for="order_number" class="block text-xs font-semibold uppercase tracking-wider text-stone-700">
                    {{ __('Masukkan Nomor Pesanan') }}
                </label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="text" 
                           id="order_number" 
                           name="order_number" 
                           value="{{ $orderNumber ?? '' }}"
                           placeholder="Contoh: YMW-20260906-XXXXX" 
                           required
                           class="flex-grow px-4 py-3 text-sm bg-[#FAF8F5] border border-stone-300 rounded-xl focus:outline-none focus:border-[#8B5E3C] focus:bg-white transition-colors">
                    <button type="submit" 
                            class="px-7 py-3 bg-[#1C1917] text-white text-xs font-semibold rounded-xl hover:bg-stone-800 transition-colors shadow-xs cursor-pointer flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        {{ __('Lacak Pesanan') }}
                    </button>
                </div>
                <p class="text-[11px] text-stone-500">
                    {{ __('Nomor pesanan dapat Anda temukan pada halaman konfirmasi checkout, email, atau invoice WhatsApp Anda.') }}
                </p>
            </form>
        </div>

        @if($searched)
            @if($order)
                <!-- Order Found Card -->
                <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs space-y-6 p-6 sm:p-8">
                    <!-- Order Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-stone-200 gap-4">
                        <div>
                            <span class="text-xs text-stone-500 block">{{ __('Nomor Pesanan') }}</span>
                            <h2 class="font-mono text-xl font-bold text-stone-900 mt-0.5">{{ $order->order_number }}</h2>
                            <p class="text-xs text-stone-500 mt-1">
                                {{ __('Dibuat pada') }} {{ $order->created_at->format('d M Y, H:i') }} WIB
                            </p>
                        </div>
                        <div class="flex flex-col sm:items-end gap-1.5">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'processing' => 'bg-blue-50 text-blue-800 border-blue-200',
                                    'shipped' => 'bg-purple-50 text-purple-800 border-purple-200',
                                    'completed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    'cancelled' => 'bg-rose-50 text-rose-800 border-rose-200',
                                ];
                                $statusLabels = [
                                    'pending' => 'Menunggu Pembayaran',
                                    'processing' => 'Sedang Diproses & Dikemas',
                                    'shipped' => 'Dalam Pengiriman Kurir',
                                    'completed' => 'Pesanan Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];
                                $colorClass = $statusColors[$order->status] ?? 'bg-stone-50 text-stone-800 border-stone-200';
                                $label = $statusLabels[$order->status] ?? ucfirst($order->status);
                            @endphp
                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $colorClass }}">
                                {{ $label }}
                            </span>
                            <span class="text-[11px] text-stone-500">
                                {{ __('Status Bayar:') }} <strong class="text-stone-700 capitalize">{{ $order->payment_status }}</strong>
                            </span>
                        </div>
                    </div>

                    <!-- Visual Timeline -->
                    @php
                        $steps = ['pending', 'processing', 'shipped', 'completed'];
                        $currentIdx = array_search($order->status, $steps, true);
                        if ($currentIdx === false && $order->status === 'cancelled') {
                            $currentIdx = -1;
                        }
                    @endphp
                    @if($currentIdx !== -1)
                        <div class="py-4">
                            <div class="grid grid-cols-4 gap-2 text-center">
                                <div class="space-y-2">
                                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold {{ $currentIdx >= 0 ? 'bg-[#8B5E3C] text-white' : 'bg-stone-100 text-stone-400' }}">✓</div>
                                    <span class="block text-[11px] font-medium {{ $currentIdx >= 0 ? 'text-stone-900' : 'text-stone-400' }}">{{ __('Pesanan Dibuat') }}</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold {{ $currentIdx >= 1 ? 'bg-[#8B5E3C] text-white' : 'bg-stone-100 text-stone-400' }}">
                                        {{ $currentIdx >= 1 ? '✓' : '2' }}
                                    </div>
                                    <span class="block text-[11px] font-medium {{ $currentIdx >= 1 ? 'text-stone-900' : 'text-stone-400' }}">{{ __('Sedang Dikemas') }}</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold {{ $currentIdx >= 2 ? 'bg-[#8B5E3C] text-white' : 'bg-stone-100 text-stone-400' }}">
                                        {{ $currentIdx >= 2 ? '✓' : '3' }}
                                    </div>
                                    <span class="block text-[11px] font-medium {{ $currentIdx >= 2 ? 'text-stone-900' : 'text-stone-400' }}">{{ __('Diserahkan Kurir') }}</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold {{ $currentIdx >= 3 ? 'bg-[#8B5E3C] text-white' : 'bg-stone-100 text-stone-400' }}">
                                        {{ $currentIdx >= 3 ? '✓' : '4' }}
                                    </div>
                                    <span class="block text-[11px] font-medium {{ $currentIdx >= 3 ? 'text-stone-900' : 'text-stone-400' }}">{{ __('Pesanan Tiba') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Shipping & Customer Info -->
                    <div class="bg-[#FAF8F5] p-5 rounded-xl border border-stone-200/80 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="font-semibold text-stone-900 block mb-1">{{ __('Informasi Penerima') }}</span>
                            <p class="text-stone-700 font-medium">{{ $order->user?->name ?? '-' }}</p>
                            <p class="text-stone-500">{{ $order->user?->phone ?? '-' }}</p>
                            <p class="text-stone-500">{{ $order->user?->email ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="font-semibold text-stone-900 block mb-1">{{ __('Alamat Pengiriman') }}</span>
                            <p class="text-stone-600 leading-relaxed">{{ $order->shipping_address }}</p>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="space-y-3">
                        <h4 class="font-semibold text-xs uppercase tracking-wider text-stone-700">{{ __('Rincian Produk') }}</h4>
                        <div class="divide-y divide-stone-100">
                            @foreach($order->items as $item)
                                <div class="py-3 flex items-center justify-between text-xs sm:text-sm">
                                    <div>
                                        <p class="font-medium text-stone-900">{{ $item->product->name ?? 'Produk YMW' }}</p>
                                        @if ($item->color || $item->size)
                                            <p class="text-[11px] text-stone-500 mt-0.5">
                                                {{ $item->variant_label }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-stone-500">Qty: {{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <span class="font-semibold text-stone-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="pt-4 border-t border-stone-200 flex justify-between items-center text-sm font-bold text-stone-900">
                            <span>{{ __('Total Pembayaran') }}</span>
                            <span class="text-[#8B5E3C]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @else
                <!-- Order Not Found Card -->
                <div class="bg-white p-8 rounded-2xl border border-stone-200/80 text-center space-y-4 shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto text-xl">✕</div>
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900">{{ __('Pesanan Tidak Ditemukan') }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 max-w-md mx-auto">
                        {{ __('Kami tidak dapat menemukan pesanan dengan nomor') }} <span class="font-mono font-bold text-stone-800">"{{ $orderNumber }}"</span>. {{ __('Pastikan kode pesanan Anda sudah benar atau hubungi CS kami.') }}
                    </p>
                    <div class="pt-2">
                        <a href="https://wa.me/6285963952243" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#724a2f] transition-colors shadow-xs">
                            {{ __('Bantuan WhatsApp CS') }}
                        </a>
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
