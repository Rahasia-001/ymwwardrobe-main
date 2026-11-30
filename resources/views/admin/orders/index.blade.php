@extends('admin.layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page_title', 'Pesanan Pelanggan')
@section('page_description', 'Pantau transaksi pemesanan, perbarui nomor resi pengiriman, dan verifikasi status pembayaran.')

@section('content')
    <!-- Status Filter Tabs -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-3 mb-6 text-xs font-medium scrollbar-none">
        @php
            $currentStatus = request('status', 'all');
            $tabs = [
                'all' => 'Semua Pesanan',
                'pending' => 'Menunggu Pembayaran',
                'processing' => 'Sedang Dikemas',
                'shipped' => 'Dalam Pengiriman',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp

        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.orders.index', array_merge(request()->except('page'), ['status' => $key])) }}" 
               class="px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center space-x-2 border {{ $currentStatus === $key ? 'bg-stone-900 text-white border-stone-900 shadow-xs' : 'bg-white text-stone-600 border-stone-200/90 hover:bg-stone-50' }}">
                <span>{{ $label }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $currentStatus === $key ? 'bg-stone-700 text-white' : 'bg-stone-100 text-stone-600' }}">
                    {{ $statusCounts[$key] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search Filter -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">

            <div class="lg:col-span-2 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan (YMW-...), nama pembeli, email, telepon..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full py-2 px-3 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-xl transition-colors">
                    Cari Pesanan
                </button>
                @if (request()->hasAny(['q']))
                    <a href="{{ route('admin.orders.index', ['status' => request('status', 'all')]) }}" class="p-2 text-stone-400 hover:text-stone-700 text-xs shrink-0" title="Reset">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Item</th>
                        <th class="px-5 py-3.5">Total Bayar</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <!-- Order Number -->
                            <td class="px-5 py-4 font-mono font-semibold text-stone-900 whitespace-nowrap">
                                {{ $order->order_number }}
                                <span class="block font-sans text-[10px] text-stone-400 font-normal">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>

                            <!-- Customer Info -->
                            <td class="px-5 py-4">
                                <span class="font-semibold text-stone-900 block">{{ $order->user?->name ?? '-' }}</span>
                                <span class="text-[11px] text-stone-500 block">{{ $order->user?->email ?? '-' }}</span>
                                <span class="text-[10px] text-stone-400 font-mono">{{ $order->user?->phone ?? '-' }}</span>
                            </td>

                            <!-- Items summary -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="font-medium text-stone-800">{{ $order->items->sum('quantity') }} pcs</span>
                                <span class="block text-[10px] text-stone-400">({{ $order->items->count() }} jenis produk)</span>
                            </td>

                            <!-- Total -->
                            <td class="px-5 py-4 font-bold text-stone-900 whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <!-- Status (Unified) -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                                @if ($order->payment_status === 'paid')
                                    <span class="block text-[9px] text-emerald-600 font-medium mt-0.5">✓ Lunas</span>
                                @elseif ($order->status !== 'cancelled')
                                    <span class="block text-[9px] text-amber-600 font-medium mt-0.5">○ Belum Bayar</span>
                                    @if ($order->payment_proof)
                                        <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[9px] font-semibold">Bukti Terunggah</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Action -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="inline-block px-3 py-1.5 bg-[#8B5E3C] hover:bg-[#724b2f] text-white font-semibold text-xs rounded-lg transition-colors shadow-xs">
                                    Detail Pesanan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-stone-400">
                                Tidak ada transaksi pesanan yang sesuai dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
