@extends('layouts.guest')

@section('title', 'Verifikasi Email - RuangBerita')

@section('content')
    <div class="mb-4 text-sm text-neutral-600">
        Terima kasih telah mendaftar! Silakan verifikasi alamat email Anda dengan mengklik tautan yang kami kirimkan ke email Anda.
    </div>

    @if (($status ?? session('status')) === 'verification-link-sent')
        <div class="mb-4 px-4 py-3 rounded-[10px] bg-[#e9f0e6] border border-[#6b9080] text-sm font-medium text-[#182a23]">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#6b9080] hover:bg-[#577769] text-white text-sm font-medium transition">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm text-neutral-600 hover:text-black">
                Keluar
            </button>
        </form>
    </div>
@endsection
