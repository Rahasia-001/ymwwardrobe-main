@extends('layouts.app')

@section('title', __('Daftar') . ' - YMW Wardrobe')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white border border-stone-200/90 rounded-2xl p-8 sm:p-10 shadow-sm">
        <!-- Title & Subtitle -->
        <div class="text-center mb-8">
            <h1 class="font-serif-brand text-3xl font-bold text-stone-900">{{ __('Daftar') }}</h1>
            <p class="text-xs text-stone-500 mt-2">{{ __('Buat akun YMW untuk menyimpan wishlist & melacak pesanan.') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 bg-red-50 border-l-4 border-red-500 text-xs text-red-700 rounded relative">
                <button type="button" 
                        onclick="this.parentElement.remove()" 
                        class="absolute top-2.5 right-2.5 text-red-400 hover:text-red-700 p-1 rounded transition-colors cursor-pointer"
                        aria-label="{{ __('Tutup') }}" 
                        title="{{ __('Tutup') }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <div class="space-y-1 pr-6">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Nama Lengkap Field -->
            <div>
                <label for="name" class="block text-xs font-medium text-stone-700 mb-1.5">{{ __('Nama Lengkap') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="{{ __('Nama kamu') }}"
                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
            </div>

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-xs font-medium text-stone-700 mb-1.5">{{ __('Email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       placeholder="email@kamuu.id"
                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-xs font-medium text-stone-700 mb-1.5">{{ __('Kata Sandi') }}</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           placeholder="{{ __('Minimal 8 karakter') }}"
                           class="w-full px-3.5 py-2.5 pr-10 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                    <button type="button" 
                            onclick="const p = this.previousElementSibling; const eye = this.querySelector('.eye-icon'); const eyeSlash = this.querySelector('.eye-slash-icon'); if (p.type === 'password') { p.type = 'text'; eye.classList.add('hidden'); eyeSlash.classList.remove('hidden'); } else { p.type = 'password'; eye.classList.remove('hidden'); eyeSlash.classList.add('hidden'); }"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-stone-400 hover:text-stone-600 focus:outline-none cursor-pointer"
                            title="{{ __('Tampilkan/Sembunyikan Kata Sandi') }}">
                        <svg class="eye-icon h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="eye-slash-icon h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Password Confirmation Field -->
            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-stone-700 mb-1.5">{{ __('Konfirmasi Kata Sandi') }}</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="{{ __('Ulangi kata sandi') }}"
                           class="w-full px-3.5 py-2.5 pr-10 text-xs bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-stone-800 transition-colors">
                    <button type="button" 
                            onclick="const p = this.previousElementSibling; const eye = this.querySelector('.eye-icon'); const eyeSlash = this.querySelector('.eye-slash-icon'); if (p.type === 'password') { p.type = 'text'; eye.classList.add('hidden'); eyeSlash.classList.remove('hidden'); } else { p.type = 'password'; eye.classList.remove('hidden'); eyeSlash.classList.add('hidden'); }"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-stone-400 hover:text-stone-600 focus:outline-none cursor-pointer"
                            title="{{ __('Tampilkan/Sembunyikan Kata Sandi') }}">
                        <svg class="eye-icon h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="eye-slash-icon h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" 
                        class="w-full py-3 bg-[#1C1917] text-white text-xs font-semibold rounded-full hover:bg-stone-800 transition-colors active:scale-[0.99] shadow-sm">
                    {{ __('Daftar') }}
                </button>
            </div>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-6">
            <div class="grow border-t border-stone-200"></div>
            <span class="shrink-0 px-3 text-xs text-stone-400 font-normal">{{ __('atau daftar dengan') }}</span>
            <div class="grow border-t border-stone-200"></div>
        </div>

        <!-- Google Register Button -->
        <a href="{{ route('auth.google') }}"
           class="w-full flex items-center justify-center gap-3 py-3 px-4 bg-white border border-stone-300 text-stone-700 text-xs font-semibold rounded-full hover:bg-stone-50 hover:border-stone-400 hover:text-stone-900 transition-all active:scale-[0.99] shadow-xs">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span>{{ __('Daftar dengan Google') }}</span>
        </a>

        <!-- Link to Login -->
        <div class="text-center mt-6 text-xs text-stone-600">
            {{ __('Sudah punya akun?') }} 
            <a href="{{ route('login') }}" class="text-[#8B5E3C] font-semibold hover:underline">
                {{ __('Masuk di sini') }}
            </a>
        </div>
    </div>
</div>
@endsection
