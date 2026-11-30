@extends('admin.layouts.admin')

@section('title', 'Katalog Produk')
@section('page_title', 'Katalog Produk')
@section('page_description', 'Kelola koleksi busana, harga jual, kuantiti stok, dan visibilitas produk di toko.')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" 
       class="inline-flex items-center space-x-2 px-4 py-2 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-lg shadow-xs transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Tambah Produk Baru</span>
    </a>
@endsection

@section('content')
    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search Keyword -->
            <div class="lg:col-span-2 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi produk..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>

            <!-- Filter Kategori -->
            <div>
                <select name="category_id" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <select name="status" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif di Toko</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif / Draft</option>
                </select>
            </div>

            <!-- Submit Button & Reset -->
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full py-2 px-3 bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors">
                    Terapkan Filter
                </button>
                @if (request()->hasAny(['q', 'category_id', 'status', 'tag']))
                    <a href="{{ route('admin.products.index') }}" class="p-2 text-stone-400 hover:text-stone-700 text-xs shrink-0" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                    <tr>
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Stok</th>
                        <th class="px-5 py-3.5">Tag</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <!-- Product Image & Name -->
                            <td class="px-5 py-3.5">
                                <div class="flex items-center space-x-3">
                                    @if ($product->image)
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-12 h-14 object-cover rounded-lg bg-stone-100 shrink-0">
                                    @else
                                        <div class="w-12 h-14 bg-stone-100 rounded-lg flex items-center justify-center text-[10px] text-stone-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="max-w-xs">
                                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="font-semibold text-stone-900 hover:text-[#8B5E3C] transition-colors line-clamp-1">
                                            {{ $product->name }}
                                        </a>
                                        <span class="block text-[11px] text-stone-400 font-mono mt-0.5">/product/{{ $product->slug }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-stone-100 text-stone-700">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <!-- Price -->
                            <td class="px-5 py-3.5 font-medium text-stone-900 whitespace-nowrap">
                                <div>Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                @if ($product->original_price && $product->original_price > $product->price)
                                    <div class="text-[10px] text-stone-400 line-through">
                                        Rp {{ number_format($product->original_price, 0, ',', '.') }}
                                    </div>
                                    <span class="text-[9px] font-bold text-rose-600">Diskon {{ $product->discount_percentage }}%</span>
                                @endif
                            </td>

                            <!-- Stock -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($product->stock == 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis (0)
                                    </span>
                                @elseif ($product->stock <= 5)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Sisa {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="font-medium text-stone-800">{{ $product->stock }} unit</span>
                                @endif
                            </td>

                            <!-- Tag -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($product->tag)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FAF8F5] text-[#8B5E3C] border border-amber-200">
                                        {{ $product->tag }}
                                    </span>
                                @else
                                    <span class="text-stone-300">-</span>
                                @endif
                            </td>

                            <!-- Status Active -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($product->is_active)
                                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-500 border border-stone-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                        <span>Draft</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="px-2.5 py-1 text-xs bg-stone-100 hover:bg-[#8B5E3C] hover:text-white text-stone-700 rounded transition-colors" title="Ubah Produk">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ addslashes($product->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-xs bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 rounded transition-colors" title="Hapus Produk">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-stone-400">
                                <p class="text-sm font-medium">Tidak ada produk yang sesuai dengan pencarian Anda.</p>
                                <a href="{{ route('admin.products.create') }}" class="inline-block mt-3 text-xs text-[#8B5E3C] font-semibold hover:underline">
                                    + Tambah Produk Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($products->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
