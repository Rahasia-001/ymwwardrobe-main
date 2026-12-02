<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'YMW Wardrobe - Curated Contemporary Fashion')</title>

    <!-- Google Fonts -->
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        window.YMW_LOCALE = '{{ app()->getLocale() }}';
        window.YMW_I18N = {
            remove: "{{ __('Hapus') }}",
            moveToCart: "{{ __('Pindahkan ke Keranjang') }}",
            addedToCart: "{{ __(':name ditambahkan ke keranjang.') }}",
            addedToWishlist: "{{ __(':name ditambahkan ke wishlist.') }}",
            removedFromWishlist: "{{ __(':name dihapus dari wishlist.') }}",
            viewCart: "{{ __('Lihat Keranjang') }}",
            viewWishlist: "{{ __('Lihat Wishlist') }}",
            close: "{{ __('Tutup') }}"
        };
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#8B5E3C] text-[#8B5E3C] antialiased flex flex-col min-h-screen">

    <!-- Global Header / Navbar -->
    <header class="bg-white border-b border-stone-200/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 relative flex items-center justify-between">
            <!-- Brand Logo from Style Guide -->
            <div class="flex items-center z-10">
                <a href="{{ route('home') }}" class="flex items-center group py-1" title="YMW Collection">
                    <img src="{{ asset('images/logo.png') }}" alt="YMW Collection" class="h-12 sm:h-14 md:h-16 w-auto object-contain transition-transform group-hover:scale-102">
                </a>
            </div>

            <!-- Navigation Links (Centered mathematically) -->
            <nav class="hidden md:flex items-center space-x-6 lg:space-x-9 text-sm font-medium text-stone-700 absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 pointer-events-auto">
                <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'text-[#8B5E3C] font-semibold' : 'hover:text-[#8B5E3C]' }} transition-colors">Shop</a>
                <a href="{{ route('new-arrivals') }}" class="{{ request()->routeIs('new-arrivals') ? 'text-[#8B5E3C] font-semibold' : 'hover:text-[#8B5E3C]' }} transition-colors">New Arrivals</a>
                <a href="{{ route('sales') }}" class="{{ request()->routeIs('sales') ? 'text-[#8B5E3C] font-semibold' : 'hover:text-[#8B5E3C]' }} transition-colors">Sales</a>
                <a href="{{ route('journey') }}" class="{{ request()->routeIs('journey') ? 'text-[#8B5E3C] font-semibold' : 'hover:text-[#8B5E3C]' }} transition-colors">Journey</a>
            </nav>

            <!-- Actions (Language Switcher, Search, Account, Wishlist, Cart) -->
            <div class="flex items-center space-x-4 sm:space-x-5 text-stone-700 z-10">
                <!-- Language Switcher (ID | EN) -->
                <div class="inline-flex items-center bg-stone-100/90 rounded-full p-0.5 border border-stone-200/80 text-[11px] font-semibold tracking-wider">
                    <a href="{{ route('locale.switch', 'id') }}" 
                       class="px-2 py-0.5 rounded-full transition-all {{ app()->getLocale() === 'id' ? 'bg-[#8B5E3C] text-white shadow-xs' : 'text-stone-500 hover:text-stone-900' }}"
                       title="Bahasa Indonesia">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}" 
                       class="px-2 py-0.5 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-[#8B5E3C] text-white shadow-xs' : 'text-stone-500 hover:text-stone-900' }}"
                       title="English">
                        EN
                    </a>
                </div>

                <!-- User Account (Link to /login if Guest) -->
                @auth
                    <div class="relative" id="user-menu-container">
                        <button type="button" 
                                id="user-menu-button"
                                onclick="YMW.toggleUserMenu(event)"
                                class="p-1.5 hover:text-[#8B5E3C] flex items-center space-x-1.5 transition-colors focus:outline-none cursor-pointer rounded-lg hover:bg-stone-100">
                            @if (auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-full object-cover border border-stone-200">
                            @else
                                <div class="w-6 h-6 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-[10px]">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="text-xs font-semibold hidden sm:inline text-stone-800">{{ Str::limit(auth()->user()->name, 12) }}</span>
                            <svg class="w-3.5 h-3.5 text-stone-400 transition-transform duration-200" id="user-menu-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="user-dropdown-menu" 
                             class="hidden absolute right-0 mt-2 w-56 bg-white border border-stone-200 rounded-xl shadow-xl py-2 z-50 divide-y divide-stone-100">
                            <div class="px-4 py-2.5 bg-stone-50/50 flex items-center space-x-3">
                                @if (auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-stone-200 shrink-0">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-stone-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[10px] text-stone-400 truncate">{{ auth()->user()->email }}</p>
                                    <span class="inline-block mt-0.5 text-[9px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-[#8B5E3C] text-white' : 'bg-stone-200 text-stone-700' }}">
                                        {{ auth()->user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}
                                    </span>
                                </div>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-4 py-2 text-xs text-stone-700 font-medium hover:bg-stone-50 transition-colors">
                                    <svg class="w-4 h-4 text-stone-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>{{ __('Profil & Identitas') }}</span>
                                </a>

                                <a href="{{ route('orders.index') }}" class="flex items-center space-x-2 px-4 py-2 text-xs text-stone-700 font-medium hover:bg-stone-50 transition-colors">
                                    <svg class="w-4 h-4 text-stone-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <span>{{ __('Pesanan Saya') }}</span>
                                </a>

                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2 text-xs text-[#8B5E3C] font-semibold hover:bg-amber-50/60 transition-colors">
                                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                        </svg>
                                        <span>{{ __('Dashboard Admin') }}</span>
                                    </a>
                                @endif

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 transition-colors font-medium">
                                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span>{{ __('Keluar (Logout)') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="p-1.5 hover:text-[#8B5E3C] transition-colors flex items-center space-x-1.5" title="{{ __('Masuk / Daftar') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-xs font-semibold hidden sm:inline text-stone-800">{{ __('Belum Login') }}</span>
                    </a>
                @endauth

                <!-- Wishlist with Badge (Opens Right Slide-Over Drawer) -->
                <button type="button" onclick="YMW.openDrawer('wishlist')" class="relative p-1.5 hover:text-[#8B5E3C] transition-colors" title="{{ __('Wishlist') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span id="wishlist-badge-count" class="absolute -top-1 -right-1 bg-[#8B5E3C] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center transition-transform shadow-xs">2</span>
                </button>

                <!-- Cart with Badge (Opens Right Slide-Over Drawer) -->
                <button type="button" onclick="YMW.openDrawer('cart')" class="relative p-1.5 hover:text-[#8B5E3C] transition-colors" title="{{ __('Keranjang Belanja') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span id="cart-badge-count" class="absolute -top-1 -right-1 bg-[#8B5E3C] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center transition-transform shadow-xs">0</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4 notification-alert transition-all">
                <div class="p-4 bg-stone-50 border-l-4 border-[#8B5E3C] border-y border-r border-stone-200/80 text-stone-800 rounded-r-xl rounded-l-xs text-sm shadow-xs flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="font-medium text-stone-800">{{ session('success') }}</span>
                    </div>
                    <button type="button" 
                            onclick="const el = this.closest('.notification-alert'); el.style.transition='opacity 0.2s ease, transform 0.2s ease'; el.style.opacity='0'; el.style.transform='translateY(-6px)'; setTimeout(() => el.remove(), 200);"
                            class="p-1.5 -mr-1 text-stone-400 hover:text-stone-700 hover:bg-stone-200/60 rounded-lg transition-colors cursor-pointer shrink-0 focus:outline-none focus:ring-2 focus:ring-[#8B5E3C]/30" 
                            aria-label="{{ __('Tutup') }}" 
                            title="{{ __('Tutup') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4 notification-alert transition-all">
                <div class="p-4 bg-red-50 border-l-4 border-red-500 border-y border-r border-red-200/80 text-red-800 rounded-r-xl rounded-l-xs text-sm shadow-xs flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="font-medium text-red-900">{{ session('error') }}</span>
                    </div>
                    <button type="button" 
                            onclick="const el = this.closest('.notification-alert'); el.style.transition='opacity 0.2s ease, transform 0.2s ease'; el.style.opacity='0'; el.style.transform='translateY(-6px)'; setTimeout(() => el.remove(), 200);"
                            class="p-1.5 -mr-1 text-red-400 hover:text-red-700 hover:bg-red-200/60 rounded-lg transition-colors cursor-pointer shrink-0 focus:outline-none focus:ring-2 focus:ring-red-400/30" 
                            aria-label="{{ __('Tutup') }}" 
                            title="{{ __('Tutup') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="bg-white border-t border-stone-200 mt-20 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-14 border-b border-stone-200">
                <!-- Column 1: Contact Us -->
                <div>
                    <h3 class="font-semibold text-xs tracking-wider text-stone-900 uppercase mb-4">{{ __('Contact Us') }}</h3>
                    <ul class="space-y-2.5 text-xs text-stone-600">
                        <li><a href="whatsapp://send?phone=6285963952243" class="hover:text-[#8B5E3C] transition-colors">+62 859-6395-2243</a></li>
                        <li><a href="mailto:halo@ymwwardrobe.id" class="hover:text-[#8B5E3C] transition-colors">ymwcollection@gmail.com</a></li>
                        <li>Malang, Jawa Timur, Indonesia</li>
                    </ul>
                </div>

                <!-- Column 2: Customers -->
                <div>
                    <h3 class="font-semibold text-xs tracking-wider text-stone-900 uppercase mb-4">{{ __('Customers') }}</h3>
                    <ul class="space-y-2.5 text-xs text-stone-600">
                        <li><a href="{{ route('returns') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('Return & Exchange') }}</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('FAQ') }}</a></li>
                        <li><a href="{{ route('shipping') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('Shipping Info') }}</a></li>
                        <li><a href="{{ route('track-order') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('Track Order') }}</a></li>
                    </ul>
                </div>

                <!-- Column 3: Company -->
                <div>
                    <h3 class="font-semibold text-xs tracking-wider text-stone-900 uppercase mb-4">{{ __('Company') }}</h3>
                    <ul class="space-y-2.5 text-xs text-stone-600">
                        <li><a href="{{ route('about') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('About YMW') }}</a></li>
                        <li><a href="{{ route('journey') }}" class="hover:text-[#8B5E3C] transition-colors">{{ __('Our Story') }}</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div>
                    <h3 class="font-semibold text-xs tracking-wider text-stone-900 uppercase mb-4">{{ __('Newsletter') }}</h3>
                    <p class="text-xs text-stone-600 mb-4 leading-relaxed">
                        {{ __('Dapatkan cerita & koleksi terbaru langsung di inbox kamu.') }}
                    </p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex items-center space-x-2">
                        @csrf
                        <input type="email" name="email" placeholder="{{ __('Email kamu') }}" required
                            class="flex-grow px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded focus:outline-none focus:border-stone-800 transition-colors">
                        <button type="submit" 
                            class="px-5 py-2.5 text-xs font-semibold bg-[#1C1917] text-white rounded hover:bg-stone-800 transition-colors cursor-pointer">
                            {{ __('Subscribe') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sub-footer (Copyright & Social Links) -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-stone-500 space-y-4 sm:space-y-0">
                <div>
                    &copy; {{ date('Y') }} YMW Wardrobe. {{ __('All rights reserved.') }}
                </div>
                <div class="flex items-center space-x-6">
                    <a href="https://instagram.com/ymw_colection" target="_blank" rel="noopener" class="hover:text-[#8B5E3C] transition-colors">Instagram</a>
                    <a href="https://tiktok.com/@mahrd1ka" target="_blank" rel="noopener" class="hover:text-[#8B5E3C] transition-colors">TikTok</a>
                    <a href="https://shopee.co.id/yurrymahardhika" target="_blank" rel="noopener" class="hover:text-[#8B5E3C] transition-colors">Shopee</a>
                </div>
            </div>
        </div>
    </footer>

    @include('components.drawers')
    @stack('scripts')
</body>
</html>
