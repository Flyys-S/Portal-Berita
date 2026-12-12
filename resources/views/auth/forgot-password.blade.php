@extends('layouts.guest')

@section('title', 'Lupa Password - RuangBerita')

@section('content')
    <div class="mb-4 text-sm text-neutral-600">
        Lupa password? Masukkan alamat email Anda dan kami akan mengirimkan tautan reset password.
    </div>

    @if ($status ?? session('status'))
        <div class="mb-4 px-4 py-3 rounded-[10px] bg-[#e9f0e6] border border-[#6b9080] text-sm font-medium text-[#182a23]">
            {{ $status ?? session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[#182a23] mb-1">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autofocus
                required
                class="w-full h-10 px-3.5 rounded-[10px] border border-[#ccd6c9] bg-white text-sm focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#6b9080] hover:bg-[#577769] text-white text-sm font-medium transition">
                Kirim Tautan Reset Password
            </button>
        </div>
    </form>
@endsection
