@extends('layouts.base')

@section('body')
    <div class="min-h-screen flex flex-col bg-[#fdfcf7] text-black">
        <x-navbar :initial-search="$initialSearch ?? request('search', '')" />

        @if (session('success') || session('error'))
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
                @if (session('success'))
                    <div class="flex items-center gap-2.5 px-4 py-3 rounded-[10px] bg-[#e9f0e6] border border-[#6b9080] text-[#182a23] text-sm font-medium">
                        <svg class="w-4 h-4 text-[#436a56] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-center gap-2.5 px-4 py-3 rounded-[10px] bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
                        <svg class="w-4 h-4 text-red-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 animate-fade-up">
            @yield('content')
        </main>

        <footer class="border-t border-[#e0dacf] bg-[#f0ece1]/60 py-6 mt-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-neutral-600">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-book.svg') }}" alt="RuangBerita" class="w-5 h-5" />
                    <span class="font-semibold text-[#436a56]">RuangBerita</span>
                    <span>— Portal Berita &amp; Blog Multi-Role</span>
                </div>
                <span>&copy; {{ date('Y') }} RuangBerita. Seluruh hak cipta dilindungi.</span>
            </div>
        </footer>
    </div>
@endsection
