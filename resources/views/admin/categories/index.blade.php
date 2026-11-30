@extends('admin.layouts.admin')

@section('title', 'Kategori Busana')
@section('page_title', 'Kategori Busana')
@section('page_description', 'Kelola klasifikasi koleksi pakaian dan aksesori YMW Wardrobe.')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}" 
       class="inline-flex items-center space-x-2 px-4 py-2 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-lg shadow-xs transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Tambah Kategori Baru</span>
    </a>
@endsection

@section('content')
    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search Keyword -->
            <div class="lg:col-span-4 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, slug, atau deskripsi kategori..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>

            <!-- Submit Button & Reset -->
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full py-2 px-3 bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors">
                    Terapkan Filter
                </button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.categories.index') }}" class="p-2 text-stone-400 hover:text-stone-700 text-xs shrink-0" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                    <tr>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Jumlah Produk</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <!-- Category Image & Name -->
                            <td class="px-5 py-3.5">
                                <div class="flex items-center space-x-3">
                                    @if ($category->image)
                                        <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-12 h-14 object-cover rounded-lg bg-stone-100 shrink-0">
                                    @else
                                        <div class="w-12 h-14 bg-stone-100 rounded-lg flex items-center justify-center text-[10px] text-stone-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="max-w-xs">
                                        <span class="font-semibold text-stone-900 line-clamp-1">
                                            {{ $category->name }}
                                        </span>
                                        <span class="block text-[11px] text-stone-400 font-mono mt-0.5">ID: #{{ $category->id }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Slug -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-stone-100 text-stone-700 font-mono">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            <!-- Products Count -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($category->products_count > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-[#8B5E3C] border border-amber-200">
                                        {{ $category->products_count }} Produk
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-stone-100 text-stone-500 border border-stone-200">
                                        0 Produk
                                    </span>
                                @endif
                            </td>

                            <!-- Description -->
                            <td class="px-5 py-3.5 text-stone-500 max-w-sm">
                                <span class="line-clamp-2">{{ $category->description ?: '-' }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="px-2.5 py-1 text-xs bg-stone-100 hover:bg-[#8B5E3C] hover:text-white text-stone-700 rounded transition-colors" title="Ubah Kategori">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ addslashes($category->name) }}?{{ $category->products_count > 0 ? ' Perhatian: Kategori ini masih memiliki ' . $category->products_count . ' produk terkait!' : '' }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-xs bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 rounded transition-colors" title="Hapus Kategori">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-stone-400">
                                <p class="text-sm font-medium">Tidak ada kategori yang sesuai dengan pencarian Anda.</p>
                                <a href="{{ route('admin.categories.create') }}" class="inline-block mt-3 text-xs text-[#8B5E3C] font-semibold hover:underline">
                                    + Tambah Kategori Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($categories->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
