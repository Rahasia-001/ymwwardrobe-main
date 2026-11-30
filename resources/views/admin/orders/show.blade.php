@extends('admin.layouts.admin')

@section('title', 'Rincian Pesanan: ' . $order->order_number)
@section('page_title', 'Rincian Pesanan ' . $order->order_number)
@section('page_description', 'Tanggal Transaksi: ' . $order->created_at->format('d F Y, H:i WIB'))

@section('header_actions')
    <a href="{{ route('admin.orders.index') }}" 
       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Kembali ke Daftar Pesanan</span>
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Left Column: Items and Financials (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Card -->
            <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-stone-200/80 flex items-center justify-between">
                    <h2 class="font-bold text-stone-900 text-sm">Daftar Busana & Aksesori Dipesan ({{ $order->items->count() }})</h2>
                    <span class="text-xs text-stone-500 font-medium">Metode Bayar: <strong class="text-stone-800 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</strong></span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-stone-600">
                        <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                            <tr>
                                <th class="px-5 py-3">Produk</th>
                                <th class="px-5 py-3">Harga Satuan</th>
                                <th class="px-5 py-3 text-center">Qty</th>
                                <th class="px-5 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center space-x-3">
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-12 h-14 object-cover rounded-lg bg-stone-100 shrink-0">
                                            @else
                                                <div class="w-12 h-14 bg-stone-100 rounded-lg flex items-center justify-center text-[10px] text-stone-400 shrink-0">
                                                    No Img
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ $item->product ? route('product.show', $item->product->slug) : '#' }}" target="_blank" 
                                                   class="font-semibold text-stone-900 hover:text-[#8B5E3C] transition-colors">
                                                    {{ $item->product->name ?? 'Produk Dihapus' }}
                                                </a>
                                                <p class="text-[10px] text-stone-400">
                                                    Kategori: {{ $item->product->category->name ?? '-' }}
                                                </p>
                                                @if ($item->color || $item->size)
                                                    <div class="flex flex-wrap gap-1.5 mt-1">
                                                        @if ($item->color)
                                                            <span class="px-2 py-0.5 bg-stone-100 text-stone-700 rounded text-[10px] font-medium">Warna: {{ $item->color }}</span>
                                                        @endif
                                                        @if ($item->size)
                                                            <span class="px-2 py-0.5 bg-stone-100 text-stone-700 rounded text-[10px] font-medium">Ukuran: {{ $item->size }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-medium text-stone-700">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-center font-bold text-stone-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right font-bold text-stone-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Financial Summary -->
                <div class="p-5 bg-stone-50/70 border-t border-stone-200/80 space-y-2.5">
                    <div class="flex justify-between text-xs text-stone-600">
                        <span>Total Rincian Barang</span>
                        <span class="font-medium text-stone-800">
                            Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between text-xs text-stone-600">
                        <span>Ongkos Kirim & Layanan Kurir</span>
                        <span class="font-medium text-stone-800">
                            Rp {{ number_format(max(0, $order->total_amount - $order->items->sum('subtotal')), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="pt-2 border-t border-stone-200 flex justify-between items-center text-sm font-bold text-stone-900">
                        <span class="font-serif-brand">Total Keseluruhan (Grand Total)</span>
                        <span class="text-base text-[#8B5E3C] font-mono">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Notes Section if available -->
            @if ($order->notes)
                <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200 text-xs text-amber-900">
                    <p class="font-bold uppercase tracking-wider text-[10px] text-amber-800 mb-1">Catatan Tambahan dari Pembeli:</p>
                    <p class="italic">"{{ $order->notes }}"</p>
                </div>
            @endif
        </div>

        <!-- Sidebar Right Column: Customer & Status Management (1 col) -->
        <div class="space-y-6">
            <!-- Update Status Form -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs"
                 x-data="{
                    status: '{{ $order->status }}',
                    get paymentLabel() {
                        if (['processing', 'shipped', 'completed'].includes(this.status)) return '✓ Lunas (Paid)';
                        if (this.status === 'cancelled') return '— Tidak relevan';
                        return '○ Belum Bayar (Unpaid)';
                    },
                    get paymentClass() {
                        if (['processing', 'shipped', 'completed'].includes(this.status)) return 'text-emerald-700 bg-emerald-50 border-emerald-200';
                        if (this.status === 'cancelled') return 'text-stone-500 bg-stone-50 border-stone-200';
                        return 'text-amber-700 bg-amber-50 border-amber-200';
                    }
                 }">
                <h2 class="font-bold text-stone-900 text-sm mb-1">Pembaruan Status Pesanan</h2>
                <p class="text-[11px] text-stone-500 mb-5">Status pembayaran otomatis menyesuaikan status pesanan.</p>

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-1.5">
                            Status Pesanan
                        </label>
                        <select name="status" x-model="status" class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Sedang Dikemas</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-1.5">
                            Status Pembayaran
                        </label>
                        <div class="px-3.5 py-2 text-xs rounded-xl border font-semibold {{ in_array($order->status, ['processing', 'shipped', 'completed']) ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($order->status === 'cancelled' ? 'text-stone-500 bg-stone-50 border-stone-200' : 'text-amber-700 bg-amber-50 border-amber-200') }}" 
                             :class="paymentClass"
                             x-text="paymentLabel">
                            @if (in_array($order->status, ['processing', 'shipped', 'completed']))
                                ✓ Lunas (Paid)
                            @elseif ($order->status === 'cancelled')
                                — Tidak relevan
                            @else
                                ○ Belum Bayar (Unpaid)
                            @endif
                        </div>
                        <p class="text-[10px] text-stone-400 mt-1">Otomatis berdasarkan status pesanan di atas.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-1.5">
                            Catatan Internal Admin
                        </label>
                        <textarea name="notes" rows="3" placeholder="Nomor resi pengiriman, catatan transfer bank..." 
                                  class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">{{ old('notes', $order->notes) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-xl shadow-xs transition-colors">
                        Simpan Status Pesanan
                    </button>
                </form>
            </div>

            <!-- Customer & Delivery Info Card -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs space-y-4">
                <h2 class="font-bold text-stone-900 text-sm border-b border-stone-100 pb-3">Informasi Pengiriman & Pembeli</h2>

                <div>
                    <span class="block text-[10px] text-stone-400 uppercase font-bold tracking-wider">Nama Penerima</span>
                    <p class="text-xs font-semibold text-stone-900 mt-0.5">{{ $order->user?->name ?? '-' }}</p>
                    <span class="inline-block mt-1 text-[9px] bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded font-medium border border-emerald-200">
                        Pengguna Terdaftar
                    </span>
                </div>

                <div>
                    <span class="block text-[10px] text-stone-400 uppercase font-bold tracking-wider">Kontak Pembeli</span>
                    <p class="text-xs text-stone-700 mt-0.5">{{ $order->user?->email ?? '-' }}</p>
                    <p class="text-xs font-mono text-stone-700 mt-0.5">{{ $order->user?->phone ?? '-' }}</p>
                </div>

                <div>
                    <span class="block text-[10px] text-stone-400 uppercase font-bold tracking-wider">Alamat Tujuan & Kurir</span>
                    <p class="text-xs text-stone-700 leading-relaxed mt-1 p-3 bg-stone-50 rounded-xl border border-stone-200/70">
                        {{ $order->shipping_address }}
                    </p>
                </div>
            </div>

            <!-- Bukti Pembayaran Card -->
            <div x-data="{ isModalOpen: false, imgLoaded: false, imgError: false }" class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h2 class="font-bold text-stone-900 text-sm">Bukti Pembayaran</h2>
                    @if ($order->payment_proof)
                        <a href="{{ route('admin.orders.downloadProof', $order) }}" class="inline-flex items-center space-x-1.5 text-xs text-[#8B5E3C] hover:text-[#724b2f] font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download</span>
                        </a>
                    @endif
                </div>

                <div class="mt-4">
                    @if ($order->payment_proof)
                        @php
                            $imageUrl = Str::startsWith($order->payment_proof, ['http://', 'https://'])
                                ? $order->payment_proof
                                : route('admin.orders.previewProof', $order);
                        @endphp
                        
                        <!-- Image Container with 4:3 Aspect Ratio, Border & Box Shadow -->
                        <div class="relative w-full aspect-[4/3] rounded-xl border border-stone-200 shadow-sm overflow-hidden bg-stone-50 group cursor-pointer"
                             @click="isModalOpen = true">
                            
                            <!-- Skeleton / Loading Placeholder -->
                            <div x-show="!imgLoaded && !imgError" class="absolute inset-0 flex items-center justify-center animate-pulse bg-stone-200">
                                <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <!-- Fallback Icon if Image Fails to Load -->
                            <div x-show="imgError" class="absolute inset-0 flex flex-col items-center justify-center bg-stone-100 text-stone-400" style="display: none;">
                                <svg class="w-10 h-10 mb-2 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-xs font-semibold">Gambar Gagal Dimuat</span>
                            </div>

                            <!-- The Actual Image -->
                            <img src="{{ $imageUrl }}" 
                                 alt="Bukti Pembayaran {{ $order->order_number }}" 
                                 class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
                                 x-show="!imgError"
                                 x-on:load="imgLoaded = true"
                                 x-on:error="imgError = true; imgLoaded = true"
                                 style="display: none;"
                                 x-bind:style="imgLoaded && !imgError ? 'display: block;' : ''"
                            >
                            
                            <!-- Zoom Icon Overlay -->
                            <div class="absolute inset-0 bg-stone-900/0 group-hover:bg-stone-900/10 transition-colors flex items-center justify-center">
                                <div class="bg-white/90 p-2 rounded-full shadow-sm opacity-0 group-hover:opacity-100 transition-opacity transform scale-90 group-hover:scale-100">
                                    <svg class="w-5 h-5 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Lightbox Modal -->
                        <div x-show="isModalOpen" 
                             style="display: none;"
                             class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/90 backdrop-blur-sm p-4"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             @keydown.escape.window="isModalOpen = false">
                            
                            <button @click="isModalOpen = false" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors bg-stone-800/50 hover:bg-stone-800 p-2 rounded-full backdrop-blur-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            
                            <img src="{{ $imageUrl }}" 
                                 @click.away="isModalOpen = false"
                                 class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl" 
                                 alt="Bukti Pembayaran (Maksimal)">
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center p-8 bg-stone-50 border border-stone-200 border-dashed rounded-xl text-stone-400">
                            <svg class="w-10 h-10 mb-2 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-xs font-semibold">Belum ada bukti pembayaran</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
