<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - YMW Wardrobe</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-stone-50 text-stone-800 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-stone-900 text-stone-300 flex flex-col justify-between shrink-0 border-r border-stone-800 h-screen sticky top-0 z-20 h-full min-h-screen">
            <div>
                <!-- Brand Header -->
                <div class="px-5 py-5 border-b border-stone-800 flex flex-col items-center">
                    <a href="{{ route('admin.dashboard') }}" class="w-full flex flex-col items-center group">
                        <!-- High Contrast Card: Crisp White Background with Border & Shadow -->
                        <div class="w-full bg-white rounded-2xl py-3.5 px-4 shadow-sm border border-stone-100 flex items-center justify-center group-hover:shadow-md group-hover:border-[#8B5E3C]/40 transition-all">
                            <img src="{{ asset('images/logo-admin.png') }}" alt="YMW Collection" class="h-12 w-auto max-w-full object-contain">
                        </div>
                        <div class="mt-3 flex items-center space-x-2">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span class="text-[10px] tracking-widest text-stone-300 group-hover:text-[#8B5E3C] uppercase font-bold transition-colors">Admin Panel</span>
                        </div>
                    </a>
                </div>

                <!-- Nav Items -->
                <nav class="p-4 space-y-1.5 text-xs font-medium">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Pesanan Pelanggan</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.products.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Katalog Produk</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>Kategori Busana</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Pelanggan / Pengguna</span>
                    </a>

                    <a href="{{ route('admin.reviews.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-[#8B5E3C] text-white font-semibold shadow-xs' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <span>Ulasan Pelanggan</span>
                    </a>
                </nav>
            </div>

            <!-- Footer: View Store & Profile -->
            <div class="p-4 border-t border-stone-800 space-y-3">
                <a href="{{ route('home') }}" target="_blank" 
                   class="flex items-center justify-center space-x-2 w-full py-2 px-3 text-xs bg-stone-800/80 hover:bg-stone-800 text-stone-200 rounded-lg transition-colors border border-stone-700/50">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Lihat Toko Utama</span>
                </a>

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2.5 min-w-0 group" title="Profil & Foto Akun">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="w-8 h-8 rounded-full object-cover border border-stone-700 shrink-0">
                        @else
                            <div class="w-8 h-8 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="overflow-hidden">
                            <p class="text-xs font-semibold text-white group-hover:text-[#D6C7B2] transition-colors truncate max-w-[100px]">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-stone-400">Administrator</p>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 text-stone-400 hover:text-red-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <!-- Top Header -->
            <header class="bg-white border-b border-stone-200/80 sticky top-0 z-30 px-6 py-4 flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold font-serif-brand text-stone-900">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-stone-500">@yield('page_description', 'Kelola operasional dan katalog toko YMW Wardrobe.')</p>
                </div>

                <div class="flex items-center space-x-3">
                    @yield('header_actions')
                    <a href="{{ route('profile.edit') }}"
                       class="hidden sm:inline-flex items-center space-x-2 px-2.5 py-1.5 rounded-xl border border-stone-200 bg-stone-50/70 hover:bg-stone-100 transition-colors"
                       title="Profil Saya">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="w-7 h-7 rounded-full object-cover border border-stone-200 shrink-0">
                        @else
                            <div class="w-7 h-7 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-xs font-semibold text-stone-800 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                    </a>
                </div>
            </header>

            <!-- Notification Messages -->
            <main class="p-6 lg:p-8 flex-1">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center space-x-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center space-x-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-xs relative">
                        <button type="button" 
                                onclick="this.parentElement.remove()" 
                                class="absolute top-3.5 right-3.5 text-rose-400 hover:text-rose-700 p-1 rounded transition-colors cursor-pointer"
                                aria-label="Tutup" 
                                title="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <p class="font-semibold mb-1 pr-6">Harap periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs pr-6">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
