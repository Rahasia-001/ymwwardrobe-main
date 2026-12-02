<!-- Toast Notification Container -->
<div id="ymw-toast-container"
     aria-live="polite"
     aria-atomic="true"
     class="fixed top-24 right-4 sm:right-6 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100vw-2rem)] sm:w-88 pointer-events-none">
</div>

<!-- Backdrop Overlay -->
<div id="drawer-backdrop" 
     onclick="YMW.closeAll()"
     class="fixed inset-0 bg-black/40 backdrop-blur-xs z-50 transition-opacity duration-300 hidden opacity-0"></div>

<!-- 1. Wishlist Slide-Over Drawer (Right Side) -->
<aside id="wishlist-drawer" 
       class="fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col"
       aria-label="Wishlist Drawer">
    <!-- Header -->
    <div class="px-6 py-5 border-b border-stone-200 flex items-center justify-between bg-stone-50/50">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <h2 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Wishlist') }}</h2>
            <span id="wishlist-header-count" class="text-xs font-semibold text-stone-500">(0)</span>
        </div>
        <button onclick="YMW.closeDrawer('wishlist')" class="text-stone-400 hover:text-stone-800 p-1 transition-colors" title="Tutup">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Items List (Scrollable) -->
    <div class="flex-grow overflow-y-auto px-6 py-4 divide-y divide-stone-100">
        <div id="wishlist-items-container"></div>

        <!-- Empty State -->
        <div id="wishlist-empty-state" class="hidden text-center py-16 space-y-3">
            <div class="w-12 h-12 rounded-full bg-stone-100 mx-auto flex items-center justify-center text-stone-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-stone-700">{{ __('Daftar keinginan kamu masih kosong') }}</p>
            <p class="text-xs text-stone-500 max-w-xs mx-auto">{{ __('Klik ikon hati pada produk yang kamu sukai untuk menyimpannya di sini.') }}</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="p-6 border-t border-stone-200 bg-stone-50/60">
        <button onclick="YMW.closeDrawer('wishlist')" 
                class="w-full py-3 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors shadow-sm">
            {{ __('Lanjut Belanja') }}
        </button>
    </div>
</aside>

<!-- 2. Cart Slide-Over Drawer (Right Side) -->
<aside id="cart-drawer" 
       class="fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col"
       aria-label="Shopping Cart Drawer">
    <!-- Header -->
    <div class="px-6 py-5 border-b border-stone-200 flex items-center justify-between bg-stone-50/50">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <h2 class="font-serif-brand text-xl font-bold text-stone-900">{{ __('Keranjang Belanja') }}</h2>
            <span id="cart-header-count" class="text-xs font-semibold text-stone-500">(0)</span>
        </div>
        <button onclick="YMW.closeDrawer('cart')" class="text-stone-400 hover:text-stone-800 p-1 transition-colors" title="Tutup">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Items List (Scrollable) -->
    <div class="flex-grow overflow-y-auto px-6 py-4">
        <div id="cart-items-container"></div>

        <!-- Empty State -->
        <div id="cart-empty-state" class="hidden text-center py-16 space-y-3">
            <div class="w-12 h-12 rounded-full bg-stone-100 mx-auto flex items-center justify-center text-stone-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-stone-700">{{ __('Keranjang belanja kamu masih kosong') }}</p>
            <p class="text-xs text-stone-500 max-w-xs mx-auto">{{ __('Temukan busana pilihan dan klik tanda &plus; untuk memasukkannya ke keranjang.') }}</p>
        </div>
    </div>

    <!-- Footer with Subtotal & Checkout -->
    <div id="cart-footer" class="p-6 border-t border-stone-200 bg-stone-50/60 space-y-4">
        <div class="flex items-center justify-between text-sm">
            <span class="text-stone-600 font-medium">{{ __('Subtotal') }}</span>
            <span id="cart-subtotal-price" class="font-bold text-stone-900 text-base">Rp 0</span>
        </div>
        <p class="text-[11px] text-stone-500">{{ __('Pajak & ongkir dihitung saat checkout') }}</p>
        
        <div class="space-y-2">
            <a href="{{ route('checkout') }}" 
               class="block w-full py-3 bg-[#8B5E3C] text-white text-xs font-semibold rounded-full hover:bg-[#7A5235]    transition-colors shadow-sm text-center">
                {{ __('Checkout Sekarang') }}
            </a>
            <button type="button" onclick="YMW.closeDrawer('cart')"
                    class="block w-full py-2.5 text-xs text-stone-600 hover:text-stone-900 text-center font-medium transition-colors">
                {{ __('Lanjut Belanja') }}
            </button>
        </div>
    </div>
</aside>
