/**
 * YMW Wardrobe Interactive Client Store
 * Mengelola pop-up slide-over Cart, Wishlist, dan Modal Autentikasi
 */

window.YMW = {
    cart: [],
    wishlist: [],

    init() {
        // Load persistent data from localStorage
        const savedCart = localStorage.getItem('ymw_cart');
        const savedWishlist = localStorage.getItem('ymw_wishlist');

        if (savedCart) {
            try {
                this.cart = JSON.parse(savedCart);
            } catch (e) {
                this.cart = [];
            }
        }

        if (savedWishlist) {
            try {
                this.wishlist = JSON.parse(savedWishlist);
            } catch (e) {
                this.wishlist = [];
            }
        } else {
            this.wishlist = [];
            this.saveWishlist();
        }

        this.updateBadges();
        this.renderCart();
        this.renderWishlist();

        // Bind global key listener for Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeAll();
            }
        });

        // Bind outside click to close user menu
        document.addEventListener('click', (e) => {
            const container = document.getElementById('user-menu-container');
            if (container && !container.contains(e.target)) {
                this.closeUserMenu();
            }
        });
    },

    saveCart() {
        localStorage.setItem('ymw_cart', JSON.stringify(this.cart));
        this.updateBadges();
        this.renderCart();
    },

    saveWishlist() {
        localStorage.setItem('ymw_wishlist', JSON.stringify(this.wishlist));
        this.updateBadges();
        this.renderWishlist();
    },

    updateBadges() {
        const cartBadge = document.getElementById('cart-badge-count');
        const wishlistBadge = document.getElementById('wishlist-badge-count');

        const totalCartItems = this.cart.reduce((sum, item) => sum + item.qty, 0);

        if (cartBadge) {
            cartBadge.textContent = totalCartItems;
            cartBadge.classList.toggle('scale-110', totalCartItems > 0);
        }

        if (wishlistBadge) {
            wishlistBadge.textContent = this.wishlist.length;
            wishlistBadge.classList.toggle('scale-110', this.wishlist.length > 0);
        }
    },

    formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    },

    escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    },

    getCartItemKey(item) {
        const variantPart = item.variant_id ? `v${item.variant_id}` : '';
        const colorPart = (item.color || 'Default').trim().toLowerCase();
        const sizePart = (item.size || 'All Size').trim().toLowerCase();
        return `${item.id}::${variantPart}::${colorPart}::${sizePart}`;
    },

    defaultProductImage: '/storage/products/aurelia-ruffle-peplum-blouse.jpg',

    safeImageUrl(url) {
        if (typeof url !== 'string') {
            return this.defaultProductImage;
        }
        const trimmed = url.trim();
        if (!trimmed || trimmed.includes('images.unsplash.com')) {
            return this.defaultProductImage;
        }
        return trimmed;
    },

    // --- Cart Actions ---
    addToCart(product, openAfter = true, qtyToAdd = null) {
        if (!this.cart) {
            const saved = localStorage.getItem('ymw_cart');
            if (saved) {
                try { this.cart = JSON.parse(saved); } catch(e) { this.cart = []; }
            } else {
                this.cart = [];
            }
        }

        const qty = qtyToAdd !== null ? Number(qtyToAdd) : (Number(product.qty) || 1);
        const normalizedProduct = {
            id: product.id,
            variant_id: product.variant_id ? Number(product.variant_id) : null,
            name: product.name,
            price: Number(product.price),
            formatted_price: product.formatted_price || this.formatRupiah(product.price),
            image: product.image,
            category: product.category || 'Collection',
            size: product.size || 'All Size',
            color: product.color || 'Default',
            max_stock: product.max_stock !== undefined && product.max_stock !== null ? Number(product.max_stock) : null,
            qty: qty
        };

        const targetKey = this.getCartItemKey(normalizedProduct);
        const existing = this.cart.find(item => this.getCartItemKey(item) === targetKey);
        if (existing) {
            existing.qty += qty;
            if (normalizedProduct.max_stock !== null && existing.qty > normalizedProduct.max_stock) {
                existing.qty = normalizedProduct.max_stock;
            }
        } else {
            this.cart.push(normalizedProduct);
        }
        this.saveCart();

        if (openAfter) {
            this.openDrawer('cart');
        }
    },

    updateCartQty(indexOrId, delta) {
        let idx = -1;
        if (typeof indexOrId === 'string' && indexOrId.startsWith('idx:')) {
            idx = Number(indexOrId.slice(4));
        } else {
            idx = this.cart.findIndex(i => i.id == indexOrId);
        }
        const item = this.cart[idx];
        if (!item) return;

        item.qty += delta;
        if (item.max_stock !== null && item.max_stock !== undefined && item.qty > Number(item.max_stock)) {
            item.qty = Number(item.max_stock);
        }
        if (item.qty <= 0) {
            this.cart.splice(idx, 1);
        }
        this.saveCart();
    },

    removeFromCart(indexOrId) {
        if (typeof indexOrId === 'string' && indexOrId.startsWith('idx:')) {
            const idx = Number(indexOrId.slice(4));
            if (idx >= 0 && idx < this.cart.length) {
                this.cart.splice(idx, 1);
            }
        } else {
            this.cart = this.cart.filter(i => i.id != indexOrId);
        }
        this.saveCart();
    },

    // --- Wishlist Actions ---
    toggleWishlist(product, openAfter = false) {
        const index = this.wishlist.findIndex(item => item.id == product.id);
        if (index > -1) {
            this.wishlist.splice(index, 1);
        } else {
            this.wishlist.push({
                id: product.id,
                name: product.name,
                price: Number(product.price),
                formatted_price: product.formatted_price || this.formatRupiah(product.price),
                image: product.image,
                category: product.category || 'Collection'
            });
        }
        this.saveWishlist();

        if (openAfter) {
            this.openDrawer('wishlist');
        }
    },

    removeFromWishlist(id) {
        this.wishlist = this.wishlist.filter(i => i.id != id);
        this.saveWishlist();
    },

    moveWishlistToCart(id) {
        const item = this.wishlist.find(i => i.id == id);
        if (item) {
            this.addToCart(item, false);
            this.removeFromWishlist(id);
            this.openDrawer('cart');
        }
    },

    // --- Drawer Renderers ---
    renderCart() {
        const container = document.getElementById('cart-items-container');
        const emptyState = document.getElementById('cart-empty-state');
        const subtotalEl = document.getElementById('cart-subtotal-price');
        const countHeader = document.getElementById('cart-header-count');

        if (!container) return;

        const totalItems = this.cart.reduce((sum, item) => sum + item.qty, 0);
        const subtotal = this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        if (countHeader) countHeader.textContent = `(${totalItems})`;
        if (subtotalEl) subtotalEl.textContent = this.formatRupiah(subtotal);

        if (this.cart.length === 0) {
            container.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            const footerEl = document.getElementById('cart-footer');
            if (footerEl) footerEl.classList.add('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');
        const footerEl = document.getElementById('cart-footer');
        if (footerEl) footerEl.classList.remove('hidden');

        container.innerHTML = this.cart.map((item, idx) => {
            const colorLabel = item.color && item.color !== 'Default' ? this.escapeHtml(item.color) : '';
            const sizeLabel = item.size ? this.escapeHtml(item.size) : '';
            const variantBadges = [
                colorLabel ? `<span class="px-1.5 py-0.5 rounded bg-stone-100 text-stone-700 text-[10px] font-medium">${colorLabel}</span>` : '',
                sizeLabel ? `<span class="px-1.5 py-0.5 rounded bg-stone-100 text-stone-700 text-[10px] font-medium">${sizeLabel}</span>` : ''
            ].filter(Boolean).join('');

            return `
            <div class="flex items-center space-x-3 py-3.5 border-b border-stone-100 last:border-b-0">
                <img src="${this.safeImageUrl(item.image)}" alt="${this.escapeHtml(item.name)}" onerror="this.onerror=null;this.src='/storage/products/aurelia-ruffle-peplum-blouse.jpg';" class="w-16 h-20 object-cover rounded-md bg-stone-100 shrink-0">
                <div class="grow min-w-0">
                    <span class="text-[10px] uppercase font-semibold text-stone-400 tracking-wider block mb-0.5">${this.escapeHtml(item.category)}</span>
                    <h4 class="text-xs font-semibold text-stone-900 truncate">${this.escapeHtml(item.name)}</h4>
                    ${variantBadges ? `<div class="flex flex-wrap gap-1 mt-1">${variantBadges}</div>` : ''}
                    <p class="text-xs font-bold text-[#8B5E3C] mt-1">${this.formatRupiah(item.price * item.qty)}</p>
                    <div class="flex items-center space-x-2 mt-2">
                        <div class="inline-flex items-center border border-stone-200 rounded-full text-xs bg-white">
                            <button type="button" onclick="YMW.updateCartQty('idx:${idx}', -1)" class="w-6 h-6 flex items-center justify-center text-stone-500 hover:text-stone-900 font-bold transition-colors cursor-pointer" aria-label="Kurangi jumlah">&minus;</button>
                            <span class="w-6 text-center text-xs font-semibold">${item.qty}</span>
                            <button type="button" onclick="YMW.updateCartQty('idx:${idx}', 1)" class="w-6 h-6 flex items-center justify-center text-stone-500 hover:text-stone-900 font-bold transition-colors cursor-pointer" aria-label="Tambah jumlah">&plus;</button>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="YMW.removeFromCart('idx:${idx}')" class="text-stone-400 hover:text-red-600 p-1 transition-colors cursor-pointer" title="${window.YMW_I18N ? window.YMW_I18N.remove : 'Hapus'}" aria-label="${window.YMW_I18N ? window.YMW_I18N.remove : 'Hapus'}">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        `;
        }).join('');
    },

    renderWishlist() {
        const container = document.getElementById('wishlist-items-container');
        const emptyState = document.getElementById('wishlist-empty-state');
        const countHeader = document.getElementById('wishlist-header-count');

        if (!container) return;

        if (countHeader) countHeader.textContent = `(${this.wishlist.length})`;

        if (this.wishlist.length === 0) {
            container.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        container.innerHTML = this.wishlist.map(item => `
            <div class="flex items-center space-x-3 py-3.5 border-b border-stone-100 last:border-b-0">
                <img src="${this.safeImageUrl(item.image)}" alt="${item.name}" onerror="this.onerror=null;this.src='/storage/products/aurelia-ruffle-peplum-blouse.jpg';" class="w-16 h-20 object-cover rounded-md bg-stone-100 flex-shrink-0">
                <div class="flex-grow min-w-0">
                    <span class="text-[10px] uppercase font-semibold text-stone-400 tracking-wider block mb-0.5">${item.category}</span>
                    <h4 class="text-xs font-semibold text-stone-900 truncate">${item.name}</h4>
                    <p class="text-xs font-bold text-stone-800 mt-1">${item.formatted_price}</p>
                    <div class="pt-2">
                        <button onclick="YMW.moveWishlistToCart(${item.id})" 
                                class="inline-flex items-center space-x-1 px-3 py-1 bg-[#1C1917] text-white text-[11px] font-medium rounded-full hover:bg-stone-800 transition-colors">
                            <span>${window.YMW_I18N ? window.YMW_I18N.moveToCart : 'Pindahkan ke Keranjang'}</span>
                        </button>
                    </div>
                </div>
                <button onclick="YMW.removeFromWishlist(${item.id})" class="text-stone-400 hover:text-red-600 p-1 transition-colors" title="${window.YMW_I18N ? window.YMW_I18N.remove : 'Hapus'}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `).join('');
    },

    // --- Drawer / Popup Controls ---
    openDrawer(type) {
        this.closeDrawer(type === 'cart' ? 'wishlist' : 'cart');
        const drawer = document.getElementById(`${type}-drawer`);
        const backdrop = document.getElementById('drawer-backdrop');

        if (drawer && backdrop) {
            backdrop.classList.remove('hidden');
            // Trigger animation frame for transition
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
                drawer.classList.remove('translate-x-full');
                drawer.classList.add('translate-x-0');
            });
            document.body.style.overflow = 'hidden';
        }
    },

    closeDrawer(type) {
        const drawer = document.getElementById(`${type}-drawer`);
        const backdrop = document.getElementById('drawer-backdrop');

        if (drawer) {
            drawer.classList.remove('translate-x-0');
            drawer.classList.add('translate-x-full');
        }

        if (backdrop) {
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
            setTimeout(() => {
                backdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    },

    toggleUserMenu(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('user-dropdown-menu');
        const chevron = document.getElementById('user-menu-chevron');
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        } else {
            menu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    },

    closeUserMenu() {
        const menu = document.getElementById('user-dropdown-menu');
        const chevron = document.getElementById('user-menu-chevron');
        if (menu && !menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    },

    closeAll() {
        this.closeDrawer('cart');
        this.closeDrawer('wishlist');
        this.closeUserMenu();
    },

    // --- Checkout & Direct Buy Helpers ---
    buyNow(product) {
        this.addToCart(product, false);
        window.location.href = '/checkout';
    },

    clearCart() {
        this.cart = [];
        this.saveCart();
    }
};

// Inisialisasi saat DOM siap
document.addEventListener('DOMContentLoaded', () => {
    window.YMW.init();
});
