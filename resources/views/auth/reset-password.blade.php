@extends('layouts.guest')

@section('title', 'Reset Password - RuangBerita')

@section('content')
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}" />

        <div>
            <label for="email" class="block text-sm font-medium text-[#182a23] mb-1">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                autocomplete="username"
                required
                class="w-full h-10 px-3.5 rounded-[10px] border border-[#ccd6c9] bg-white text-sm focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[#182a23] mb-1">Password Baru</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
                autofocus
                required
                class="w-full h-10 px-3.5 rounded-[10px] border border-[#ccd6c9] bg-white text-sm focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-[#182a23] mb-1">Konfirmasi Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                required
                class="w-full h-10 px-3.5 rounded-[10px] border border-[#ccd6c9] bg-white text-sm focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#6b9080] hover:bg-[#577769] text-white text-sm font-medium transition">
                Reset Password
            </button>
        </div>
    </form>
@endsection
