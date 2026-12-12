@extends('layouts.base')

@section('body')
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#fdfcf7]">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-book.svg') }}" alt="RuangBerita" class="w-10 h-10" />
                <span class="text-2xl font-semibold text-[#436a56]">RuangBerita</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white border border-[#e0dacf] shadow-sm overflow-hidden sm:rounded-2xl">
            @yield('content')
        </div>
    </div>
@endsection
