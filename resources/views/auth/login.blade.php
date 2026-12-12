@extends('layouts.base')

@section('title', 'Masuk - RuangBerita')

@section('body')
    <div class="min-h-screen bg-[#fdfcf7] grid grid-cols-1 lg:grid-cols-2">
        {{-- Panel Kiri --}}
        <div class="hidden lg:flex flex-col justify-between bg-[#e9f0e6] rounded-r-[38px] p-12 relative overflow-hidden">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-book.svg') }}" alt="RuangBerita" class="w-9 h-9" />
                <span class="text-2xl font-semibold text-[#436a56]">RuangBerita</span>
            </div>

            <div class="max-w-lg space-y-4">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#cad1c8] text-[#182a23] text-xs font-medium">
                    Portal Berita &amp; Editorial Terkurasi
                </span>
                <h2 class="text-4xl font-semibold text-[#182a23] leading-snug">
                    Berita Terpercaya, Analisis Mendalam, Satu Ruang Baca.
                </h2>
                <p class="text-neutral-600 text-base leading-relaxed">
                    Masuk untuk membaca liputan terkini, menyimpan bacaan favorit, berdiskusi di kolom komentar, atau menulis artikel sebagai kontributor.
                </p>
            </div>

            <div class="text-xs text-neutral-500">
                RuangBerita &bull; Akses Terautentikasi
            </div>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md space-y-6">
                <div class="flex items-center gap-2.5 lg:hidden mb-2">
                    <img src="{{ asset('images/logo-book.svg') }}" alt="RuangBerita" class="w-8 h-8" />
                    <span class="text-xl font-semibold text-[#436a56]">RuangBerita</span>
                </div>

                <div>
                    <h1 class="text-[32px] font-medium text-black leading-tight">
                        Selamat Datang Kembali!
                    </h1>
                    <p class="mt-2 text-sm text-neutral-700">
                        Masukkan email dan password Anda untuk mengakses portal berita.
                    </p>
                </div>

                @if ($status ?? session('status'))
                    <div class="px-4 py-3 rounded-[10px] bg-[#e9f0e6] border border-[#6b9080] text-sm font-medium text-[#182a23]">
                        {{ $status ?? session('status') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-black mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email Anda"
                            autocomplete="username"
                            autofocus
                            class="w-full h-10 px-4 rounded-[10px] bg-white border border-black text-sm text-black placeholder:text-[#5d5d5d] focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                            required
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-black mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                class="w-full h-10 pl-4 pr-11 rounded-[10px] bg-white border border-black text-sm text-black placeholder:text-[#5d5d5d] focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                                required
                            />
                            <button
                                type="button"
                                data-password-toggle="password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-600 hover:text-black"
                                aria-label="Tampilkan password"
                            >
                                <svg data-eye class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg data-eye-off class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                                class="rounded border-neutral-400 text-[#6b9080] focus:ring-[#6b9080]"
                            />
                            <span class="text-neutral-700">Ingat saya</span>
                        </label>

                        @if ($canResetPassword ?? Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-[#1976d2] hover:underline font-medium"
                            >
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="w-full h-10 rounded-[10px] bg-[#6b9080] hover:bg-[#577769] text-white text-sm font-medium transition"
                    >
                        Masuk
                    </button>
                </form>

                <p class="text-center text-sm text-black">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-[#1976d2] hover:underline font-medium">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
