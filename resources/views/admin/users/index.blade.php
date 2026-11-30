@extends('admin.layouts.admin')

@section('title', 'Direktori Pengguna & Pelanggan')
@section('page_title', 'Direktori Pengguna & Pelanggan')
@section('page_description', 'Kelola basis data pelanggan dan akun pengelola toko YMW Wardrobe.')

@section('content')
    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2 relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor telepon pelanggan..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>

            <div class="flex items-center space-x-2">
                <select name="role" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C]">
                    <option value="all">Semua Peran</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Pelanggan (User)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold rounded-xl transition-colors shrink-0">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama & Kontak</th>
                        <th class="px-5 py-3.5">Peran (Role)</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Alamat Pengiriman</th>
                        <th class="px-5 py-3.5 text-center">Jumlah Pesanan</th>
                        <th class="px-5 py-3.5">Total Kontribusi Belanja</th>
                        <th class="px-5 py-3.5 text-right">Terdaftar Sejak</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <!-- Name & Contacts -->
                            <td class="px-5 py-4">
                                <div class="flex items-center space-x-3">
                                    @if ($user->avatar_url)
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-full object-cover border border-stone-200 shrink-0 shadow-2xs">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-stone-200 text-stone-700 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $user->name }}</p>
                                        <p class="text-[11px] text-stone-500">{{ $user->email }}</p>
                                        <p class="text-[10px] text-stone-400 font-mono">{{ $user->phone ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#8B5E3C] text-white">
                                        Admin Toko
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-stone-100 text-stone-700">
                                        Pelanggan
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($user->is_blocked)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700">
                                        Diblokir
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-100 text-emerald-700">
                                        Aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Address -->
                            <td class="px-5 py-4 text-stone-600 max-w-xs truncate">
                                {{ $user->address ?? '-' }}
                            </td>

                            <!-- Orders Count -->
                            <td class="px-5 py-4 text-center font-semibold text-stone-900 whitespace-nowrap">
                                {{ $user->orders_count }} transaksi
                            </td>

                            <!-- Total Spent -->
                            <td class="px-5 py-4 font-bold text-stone-900 whitespace-nowrap">
                                Rp {{ number_format($user->orders_sum_total_amount ?? 0, 0, ',', '.') }}
                            </td>

                            <!-- Registered date -->
                            <td class="px-5 py-4 text-right text-stone-400 font-mono text-[11px] whitespace-nowrap">
                                {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if(auth()->id() !== $user->id)
                                    @if ($user->is_blocked)
                                        <form action="{{ route('admin.users.unblock', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin membuka blokir pengguna ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[10px] font-semibold text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 rounded-lg transition-colors border border-emerald-200">
                                                Buka Blokir
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.block', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin memblokir pengguna ini? Mereka tidak akan bisa login.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[10px] font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors border border-red-200">
                                                Blokir
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-stone-400">
                                Tidak ada akun pengguna yang sesuai dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
