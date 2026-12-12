@extends('layouts.guest')

@section('title', 'Konfirmasi Password - RuangBerita')

@section('content')
    <div class="mb-4 text-sm text-neutral-600">
        Ini adalah area aman aplikasi. Silakan konfirmasi password Anda sebelum melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-sm font-medium text-[#182a23] mb-1">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                autofocus
                required
                class="w-full h-10 px-3.5 rounded-[10px] border border-[#ccd6c9] bg-white text-sm focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#6b9080] hover:bg-[#577769] text-white text-sm font-medium transition">
                Konfirmasi
            </button>
        </div>
    </form>
@endsection
