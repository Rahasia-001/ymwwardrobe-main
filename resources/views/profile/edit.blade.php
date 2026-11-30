@extends('layouts.app')

@section('title', __('Profil & Identitas Pemesanan') . ' - YMW Wardrobe')

@section('content')
    <!-- Breadcrumb & Page Header -->
    <section class="bg-[#FAF8F5] border-b border-stone-200 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-xs text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">{{ __('Beranda') }}</a>
                <span>/</span>
                <span class="font-medium text-stone-900">{{ __('Profil Saya') }}</span>
            </nav>
            <h1 class="font-serif-brand text-2xl sm:text-3xl font-bold text-stone-900">
                {{ __('Profil & Identitas Pemesanan') }}
            </h1>
            <p class="text-xs text-stone-500 mt-1.5">
                {{ __('Kelola data diri, alamat pengiriman default untuk checkout, serta keamanan akun Anda.') }}
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- Flash Alert Sukses -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-xs text-emerald-800 rounded-xl relative shadow-xs flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1 cursor-pointer" aria-label="{{ __('Tutup') }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Flash Alert Error -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-xs text-red-700 rounded-xl relative shadow-xs">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-red-400 hover:text-red-700 p-1 cursor-pointer" aria-label="{{ __('Tutup') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <p class="font-bold text-red-800 mb-1.5">{{ __('Terjadi kesalahan dalam pengisian formulir:') }}</p>
                <ul class="list-disc list-inside space-y-1 pr-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT COLUMN: Formulir Edit Profil & Alamat Pemesanan (8/12) -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- 1. Formulir Data Pribadi & Identitas Pemesanan -->
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-xs space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="border-b border-stone-100 pb-4">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-7 h-7 rounded-full bg-[#8B5E3C] text-white text-xs font-bold flex items-center justify-center">1</span>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900">{{ __('Identitas Pemesan & Alamat Pengiriman') }}</h2>
                                <p class="text-[11px] text-stone-500 mt-0.5">{{ __('Data ini akan otomatis terisi pada formulir checkout saat berbelanja.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Foto Profil -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-xl bg-stone-50 border border-stone-200/80">
                        <div class="relative shrink-0 w-20 h-20 mx-auto sm:mx-0">
                            @if ($user->avatar_url)
                                <img id="avatar-preview-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-white shadow-sm">
                            @else
                                <div id="avatar-preview-fallback" class="w-20 h-20 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-2xl shadow-sm border-2 border-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <img id="avatar-preview-img" src="" alt="Preview" class="hidden w-20 h-20 rounded-full object-cover border-2 border-white shadow-sm">
                            @endif
                        </div>

                        <div class="flex-1 space-y-2 text-center sm:text-left">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <label for="avatar" class="cursor-pointer inline-flex items-center space-x-1.5 px-3.5 py-1.5 bg-white border border-stone-300 rounded-full text-xs font-semibold text-stone-700 hover:bg-stone-100 hover:border-stone-400 transition-colors shadow-2xs">
                                    <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ __('Pilih Foto Profil') }}</span>
                                </label>
                                <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewAvatar(this)">

                                @if ($user->avatar)
                                    <button type="button" onclick="document.getElementById('delete-avatar-form').submit();"
                                            class="inline-flex items-center space-x-1 px-3 py-1.5 text-xs text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-full border border-rose-200 transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        <span>{{ __('Hapus Foto') }}</span>
                                    </button>
                                @endif
                            </div>
                            <p class="text-[11px] text-stone-500">
                                {{ __('Format didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2MB.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Kontak & Nama -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Nama Lengkap *') }}</label>
                            <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}"
                                   placeholder="{{ __('Nama lengkap Anda') }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Alamat Email') }}</label>
                            <div class="relative">
                                <input type="email" id="email" value="{{ $user->email }}" disabled
                                       class="w-full px-3.5 py-2.5 text-xs bg-stone-100 border border-stone-200 text-stone-500 rounded-lg cursor-not-allowed">
                                @if ($user->google_id)
                                    <span class="absolute inset-y-0 right-3 flex items-center text-[10px] text-stone-400">
                                        {{ __('Terkoneksi Google') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-[10px] text-stone-400 mt-1">{{ __('Email utama akun tidak dapat diubah.') }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="phone" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Nomor WhatsApp / HP *') }}</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="08123456789"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                            <p class="text-[10px] text-stone-400 mt-1">{{ __('Digunakan kurir untuk konfirmasi dan pelacakan paket pesanan Anda.') }}</p>
                        </div>
                    </div>

                    <!-- Alamat Pengiriman -->
                    <div class="pt-2 border-t border-stone-100 space-y-4">
                        <div>
                            <label for="address" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Alamat Lengkap (Jalan, RT/RW, No. Rumah) *') }}</label>
                            <textarea id="address" name="address" rows="3"
                                      placeholder="{{ __('Contoh: Jl. Soekarno Hatta No. 45, RT 02/RW 04, Lowokwaru') }}"
                                      class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Kota / Kabupaten *') }}</label>
                                <input type="text" id="city" name="city" value="{{ old('city', $user->city ?? 'Kota Malang') }}"
                                       placeholder="Kota Malang"
                                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                            </div>

                            <div>
                                <label for="postal_code" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Kode Pos') }}</label>
                                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                                       placeholder="65141"
                                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan Profil -->
                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="px-6 py-2.5 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-all active:scale-[0.99] shadow-sm flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ __('Simpan Identitas Pemesanan') }}</span>
                        </button>
                    </div>
                </form>

                <!-- 2. Formulir Ubah Kata Sandi -->
                <form action="{{ route('profile.password') }}" method="POST" class="bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-xs space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="border-b border-stone-100 pb-4">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-7 h-7 rounded-full bg-stone-700 text-white text-xs font-bold flex items-center justify-center">2</span>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900">{{ __('Keamanan & Kata Sandi') }}</h2>
                                <p class="text-[11px] text-stone-500 mt-0.5">{{ __('Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.') }}</p>
                            </div>
                        </div>
                    </div>

                    @if (! empty($user->password))
                        <div>
                            <label for="current_password" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Kata Sandi Saat Ini *') }}</label>
                            <input type="password" id="current_password" name="current_password" required
                                   placeholder="••••••••"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                        </div>
                    @else
                        <div class="p-3 bg-amber-50 border border-amber-200 text-xs text-amber-800 rounded-lg">
                            {{ __('Akun ini didaftarkan via Google OAuth. Anda dapat membuat kata sandi baru untuk login manual.') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Kata Sandi Baru *') }}</label>
                            <input type="password" id="password" name="password" required
                                   placeholder="{{ __('Minimal 8 karakter') }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('Konfirmasi Kata Sandi Baru *') }}</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                   placeholder="{{ __('Ulangi kata sandi baru') }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="px-6 py-2.5 bg-stone-200 text-stone-800 text-xs font-semibold rounded-full hover:bg-stone-300 transition-colors active:scale-[0.99]">
                            {{ __('Perbarui Kata Sandi') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT COLUMN: Ringkasan Akun & Riwayat Pesanan (4/12) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Kartu Ringkasan Akun -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs text-center">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover mx-auto shadow-sm border border-stone-200">
                    @else
                        <div class="w-16 h-16 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-2xl mx-auto shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <h3 class="font-serif-brand text-lg font-bold text-stone-900 mt-3">{{ $user->name }}</h3>
                    <p class="text-xs text-stone-500">{{ $user->email }}</p>

                    <div class="mt-3 flex items-center justify-center gap-1.5">
                        <span class="inline-block text-[10px] uppercase tracking-wider font-semibold px-2.5 py-0.5 rounded-full {{ $user->isAdmin() ? 'bg-[#8B5E3C] text-white' : 'bg-stone-100 text-stone-700 border border-stone-200' }}">
                            {{ $user->isAdmin() ? 'Administrator' : 'Pelanggan Terdaftar' }}
                        </span>
                        @if ($user->google_id)
                            <span class="inline-block text-[10px] font-medium px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                Google
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 pt-5 border-t border-stone-100 text-left space-y-2 text-xs text-stone-600">
                        <div class="flex justify-between">
                            <span class="text-stone-400">{{ __('Bergabung:') }}</span>
                            <span class="font-medium text-stone-800">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">{{ __('Total Pesanan:') }}</span>
                            <span class="font-bold text-stone-900">{{ $user->orders()->count() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Kartu Pesanan Terakhir -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100 mb-4">
                        <h4 class="text-xs font-bold text-stone-900 uppercase tracking-wider">{{ __('Pesanan Terakhir') }}</h4>
                        <a href="{{ route('orders.index') }}" class="text-[11px] text-[#8B5E3C] font-semibold hover:underline">{{ __('Lihat Semua') }} &rarr;</a>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <div class="text-center py-6">
                            <div class="w-10 h-10 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <p class="text-xs text-stone-500 font-medium">{{ __('Belum ada riwayat pesanan.') }}</p>
                            <a href="{{ route('shop') }}" class="inline-block mt-3 px-4 py-1.5 bg-[#8B5E3C] text-white text-[11px] font-semibold rounded-full hover:bg-[#6F472B] transition-colors">
                                {{ __('Jelajahi Koleksi') }}
                            </a>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($recentOrders as $order)
                                <a href="{{ route('checkout.success', $order->order_number) }}"
                                   class="block p-3 rounded-xl border border-stone-100 bg-stone-50/50 hover:bg-stone-50 hover:border-[#8B5E3C]/50 transition-colors group">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="font-bold font-mono text-stone-900 group-hover:text-[#8B5E3C] transition-colors">{{ $order->order_number }}</span>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $order->status_badge_class }}">
                                            {{ __($order->status_label) }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-stone-500 mt-1.5">
                                        <span>{{ $order->created_at->format('d/m/Y') }} &bull; {{ $order->items->sum('quantity') }} {{ __('item') }}</span>
                                        <span class="font-semibold text-stone-800">{{ $order->formatted_total }}</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center justify-between text-[10px]">
                                        @if ($order->isManualPaymentMethod() && $order->status === 'pending' && ! $order->payment_proof)
                                            <span class="font-semibold text-amber-700">{{ __('Perlu upload bukti transfer') }}</span>
                                        @elseif ($order->payment_proof && $order->status === 'pending')
                                            <span class="font-semibold text-blue-700">{{ __('Bukti terunggah') }}</span>
                                        @else
                                            <span class="text-stone-400">{{ __($order->payment_method_label) }}</span>
                                        @endif
                                        <span class="font-semibold text-[#8B5E3C] group-hover:underline">{{ __('Detail Invoice') }} &rarr;</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-3 border-t border-stone-100 text-center">
                            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#8B5E3C] hover:underline">
                                <span>{{ __('Kelola Semua Pesanan Saya') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </section>

    @if ($user->avatar)
        <form id="delete-avatar-form" action="{{ route('profile.avatar.destroy') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file foto profil melebihi batas 2MB. Silakan pilih foto lain.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('avatar-preview-img');
                    const fallback = document.getElementById('avatar-preview-fallback');
                    if (img) {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    }
                    if (fallback) {
                        fallback.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
