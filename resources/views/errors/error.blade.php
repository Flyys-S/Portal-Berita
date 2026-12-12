@extends('layouts.base')

@section('title', "{$status} {$title} - RuangBerita")

@section('body')
    @php
        $isAuthenticated = auth()->check();
    @endphp
    <div class="min-h-screen bg-[#fdfcf7] flex flex-col items-center justify-center px-6 py-12">
        <div class="w-full max-w-lg bg-[#e9f0e6] border border-[#d2dcce] rounded-[16px] p-8 sm:p-10 text-center space-y-5 shadow-sm">
            <div class="mx-auto w-14 h-14 rounded-2xl bg-[#cad1c8] text-[#182a23] flex items-center justify-center">
                @if ($status === 403)
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                @else
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><circle cx="11.5" cy="14.5" r="2.5"/><path d="M13.3 16.3 15 18"/></svg>
                @endif
            </div>

            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#436a56]">
                    RuangBerita
                </p>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    {{ $heading }}
                </h1>
                <p class="text-sm text-[#59665e] leading-relaxed">
                    {{ $description }}
                </p>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="{{ $isAuthenticated ? route('home') : route('login') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    {{ $isAuthenticated ? 'Kembali ke Beranda' : 'Ke Halaman Masuk' }}
                </a>

                @if ($isAuthenticated)
                    <a
                        href="{{ route('profile.show') }}"
                        class="px-5 py-2.5 rounded-[8px] bg-white border border-[#ccd6c9] text-sm font-medium text-[#182a23] hover:bg-[#f6f7f3] transition"
                    >
                        Profil Saya
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
