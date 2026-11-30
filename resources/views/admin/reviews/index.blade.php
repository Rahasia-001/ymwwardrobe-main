@extends('admin.layouts.admin')

@section('title', 'Manajemen Ulasan Pelanggan')
@section('page_title', 'Ulasan Pelanggan')
@section('page_description', 'Pantau, balas, sembunyikan, atau hapus ulasan produk dari pelanggan YMW Wardrobe.')

@section('content')
    <!-- Ringkasan Statistik Ulasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Total Ulasan</p>
            <p class="text-2xl font-bold text-stone-900 font-serif-brand mt-1">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-stone-400 mt-0.5">Seluruh ulasan masuk</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Rata-rata Rating</p>
            <div class="flex items-center gap-2 mt-1">
                <p class="text-2xl font-bold text-stone-900 font-serif-brand">{{ number_format($stats['average_rating'], 1) }}</p>
                <span class="text-amber-500 text-base">★</span>
            </div>
            <p class="text-[11px] text-stone-400 mt-0.5">Skala bintang 1.0 - 5.0</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Status Visibilitas</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-lg font-bold text-emerald-700">{{ $stats['visible'] }} Tampil</span>
                <span class="text-stone-300">/</span>
                <span class="text-sm font-semibold text-stone-500">{{ $stats['hidden'] }} Tersembunyi</span>
            </div>
            <p class="text-[11px] text-stone-400 mt-0.5">Kontrol tampilan di toko publik</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Menunggu Balasan</p>
            <p class="text-2xl font-bold {{ $stats['unreplied'] > 0 ? 'text-[#8B5E3C]' : 'text-emerald-700' }} font-serif-brand mt-1">
                {{ $stats['unreplied'] }}
            </p>
            <p class="text-[11px] text-stone-400 mt-0.5">Ulasan belum dibalas admin</p>
        </div>
    </div>

    <!-- Quick Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-5 text-xs font-medium">
        @php
            $currentStatus = request('status', 'all');
            $currentReply = request('reply', 'all');
        @endphp

        <a href="{{ route('admin.reviews.index', request()->except(['page', 'status', 'reply'])) }}"
           class="px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center gap-2 border {{ $currentStatus === 'all' && $currentReply === 'all' ? 'bg-stone-900 text-white border-stone-900 shadow-xs' : 'bg-white text-stone-600 border-stone-200/90 hover:bg-stone-50' }}">
            <span>Semua Ulasan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $currentStatus === 'all' && $currentReply === 'all' ? 'bg-stone-700 text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $stats['total'] }}
            </span>
        </a>

        <a href="{{ route('admin.reviews.index', array_merge(request()->except(['page', 'reply']), ['status' => 'visible'])) }}"
           class="px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center gap-2 border {{ $currentStatus === 'visible' ? 'bg-stone-900 text-white border-stone-900 shadow-xs' : 'bg-white text-stone-600 border-stone-200/90 hover:bg-stone-50' }}">
            <span>Ditampilkan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $currentStatus === 'visible' ? 'bg-stone-700 text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $stats['visible'] }}
            </span>
        </a>

        <a href="{{ route('admin.reviews.index', array_merge(request()->except(['page', 'reply']), ['status' => 'hidden'])) }}"
           class="px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center gap-2 border {{ $currentStatus === 'hidden' ? 'bg-stone-900 text-white border-stone-900 shadow-xs' : 'bg-white text-stone-600 border-stone-200/90 hover:bg-stone-50' }}">
            <span>Disembunyikan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $currentStatus === 'hidden' ? 'bg-stone-700 text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $stats['hidden'] }}
            </span>
        </a>

        <a href="{{ route('admin.reviews.index', array_merge(request()->except(['page', 'status']), ['reply' => 'unreplied'])) }}"
           class="px-3.5 py-2 rounded-xl whitespace-nowrap transition-colors flex items-center gap-2 border {{ $currentReply === 'unreplied' ? 'bg-stone-900 text-white border-stone-900 shadow-xs' : 'bg-white text-stone-600 border-stone-200/90 hover:bg-stone-50' }}">
            <span>Belum Dibalas</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $currentReply === 'unreplied' ? 'bg-stone-700 text-white' : 'bg-amber-50 text-[#8B5E3C]' }}">
                {{ $stats['unreplied'] }}
            </span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari komentar, nama pelanggan, produk, atau kode pesanan..."
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>

            <div>
                <select name="product_id" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="">Semua Produk</option>
                    @foreach ($products as $prod)
                        <option value="{{ $prod->id }}" {{ (string) request('product_id') === (string) $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="rating" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="all">Semua Rating</option>
                    @for ($star = 5; $star >= 1; $star--)
                        <option value="{{ $star }}" {{ (string) request('rating') === (string) $star ? 'selected' : '' }}>
                            {{ $star }} Bintang
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <select name="status" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="all">Semua Visibilitas</option>
                    <option value="visible" {{ request('status') === 'visible' ? 'selected' : '' }}>Ditampilkan</option>
                    <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Disembunyikan</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'product_id', 'rating', 'status', 'reply']))
                    <a href="{{ route('admin.reviews.index') }}" class="p-2 text-stone-400 hover:text-stone-700 text-xs shrink-0" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                    <tr>
                        <th class="px-5 py-3.5">Pelanggan & Pesanan</th>
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Rating & Ulasan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($reviews as $review)
                        <tr x-data="{ openReply: false }" class="hover:bg-stone-50/60 transition-colors align-top">
                            <!-- Customer & Order -->
                            <td class="px-5 py-4 min-w-[190px]">
                                <div class="flex items-center gap-3">
                                    @if ($review->user?->avatar_url)
                                        <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}"
                                             class="w-9 h-9 rounded-full object-cover border border-stone-200 shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ strtoupper(mb_substr($review->user?->name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-stone-900 truncate">{{ $review->user?->name ?? 'Pengguna Dihapus' }}</p>
                                        <p class="text-[11px] text-stone-500 truncate">{{ $review->user?->email ?? '-' }}</p>
                                        @if ($review->order)
                                            <a href="{{ route('admin.orders.show', $review->order) }}"
                                               class="inline-block text-[10px] font-mono text-[#8B5E3C] hover:underline mt-0.5">
                                                {{ $review->order->order_number }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Product -->
                            <td class="px-5 py-4 min-w-[200px]">
                                @if ($review->product)
                                    <div class="flex items-center gap-2.5">
                                        @if ($review->product->image)
                                            <img src="{{ $review->product->image }}" alt="{{ $review->product->name }}"
                                                 class="w-10 h-12 object-cover rounded-lg bg-stone-100 shrink-0">
                                        @else
                                            <div class="w-10 h-12 rounded-lg bg-stone-100 flex items-center justify-center text-[9px] text-stone-400 shrink-0">
                                                No Img
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('product.show', $review->product->slug) }}" target="_blank"
                                               class="font-semibold text-stone-900 hover:text-[#8B5E3C] line-clamp-1">
                                                {{ $review->product->name }}
                                            </a>
                                            <span class="text-[10px] text-stone-400 block mt-0.5">
                                                {{ $review->product->category->name ?? 'Tanpa Kategori' }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-stone-400 italic">Produk telah dihapus</span>
                                @endif
                            </td>

                            <!-- Rating, Comment & Admin Reply -->
                            <td class="px-5 py-4 min-w-[300px] max-w-md">
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center text-amber-500 text-sm">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                    <span class="text-[11px] font-bold text-stone-800">{{ $review->rating }}/5</span>
                                    <span class="text-[10px] text-stone-400">• {{ $review->created_at->format('d M Y, H:i') }}</span>
                                </div>

                                @if ($review->comment)
                                    <p class="text-xs text-stone-700 mt-1.5 leading-relaxed">{{ $review->comment }}</p>
                                @else
                                    <p class="text-xs text-stone-400 italic mt-1.5">Tanpa komentar tertulis.</p>
                                @endif

                                @if ($review->admin_reply)
                                    <div class="mt-2.5 p-2.5 rounded-xl bg-[#FAF8F5] border border-stone-200/80">
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#8B5E3C]">Balasan Admin</span>
                                            @if ($review->replied_at)
                                                <span class="text-[10px] text-stone-400">{{ $review->replied_at->format('d M Y, H:i') }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-stone-700 leading-relaxed">{{ $review->admin_reply }}</p>
                                    </div>
                                @endif

                                <!-- Inline Form Balasan Admin -->
                                <div x-show="openReply" x-cloak class="mt-3 p-3 rounded-xl bg-stone-50 border border-stone-200">
                                    <form action="{{ route('admin.reviews.reply', $review) }}" method="POST" class="space-y-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <label for="reply-{{ $review->id }}" class="block text-[11px] font-semibold text-stone-700">
                                            {{ $review->admin_reply ? 'Perbarui Balasan Resmi' : 'Tulis Balasan Resmi Admin' }}
                                        </label>
                                        <textarea id="reply-{{ $review->id }}" name="admin_reply" rows="3" maxlength="1000"
                                                  placeholder="Tulis tanggapan atau ucapan terima kasih untuk pelanggan... (kosongkan untuk menghapus balasan)"
                                                  class="w-full px-3 py-2 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#8B5E3C] resize-none">{{ $review->admin_reply }}</textarea>
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" @click="openReply = false"
                                                    class="px-3 py-1.5 text-[11px] font-medium text-stone-600 hover:text-stone-900 cursor-pointer">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                    class="px-3.5 py-1.5 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-[11px] font-semibold rounded-lg transition-colors cursor-pointer">
                                                Simpan Balasan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </td>

                            <!-- Visibility & Reply Status -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1.5">
                                    @if ($review->is_visible)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Tampil di Toko
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                            Disembunyikan
                                        </span>
                                    @endif

                                    @if ($review->admin_reply)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-[#8B5E3C] border border-amber-200/80">
                                            Sudah Dibalas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-stone-50 text-stone-500 border border-stone-200">
                                            Belum Dibalas
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="openReply = !openReply"
                                            class="px-2.5 py-1.5 text-[11px] font-semibold bg-amber-50 hover:bg-[#8B5E3C] text-[#8B5E3C] hover:text-white border border-amber-200/80 rounded-lg transition-colors cursor-pointer">
                                        {{ $review->admin_reply ? 'Edit Balasan' : 'Balas' }}
                                    </button>

                                    <form action="{{ route('admin.reviews.toggleVisibility', $review) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 text-[11px] font-semibold rounded-lg border transition-colors cursor-pointer {{ $review->is_visible ? 'bg-stone-100 hover:bg-stone-200 text-stone-700 border-stone-200' : 'bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border-emerald-200' }}">
                                            {{ $review->is_visible ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 text-[11px] font-semibold bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 rounded-lg transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-stone-400">
                                Belum ada ulasan pelanggan yang sesuai dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reviews->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@endsection
