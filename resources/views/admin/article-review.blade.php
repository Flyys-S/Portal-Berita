@extends('layouts.app')

@section('title', "Tinjau Artikel: {$article->title} - RuangBerita")

@section('content')
    @php
        $thumbnailUrl = \App\Support\PortalHelper::thumbnailUrl($article->thumbnail);
    @endphp

    <div class="space-y-6">
        <x-admin-nav />

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-[#182a23]">Tinjau Artikel</h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Periksa kelayakan konten sebelum diterbitkan atau kembalikan ke penulis dengan catatan.
                </p>
            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-[8px] bg-[#e9f0e6] text-[#436a56] text-sm font-medium"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Kembali ke Dashboard Admin
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Konten --}}
            <div class="lg:col-span-8 bg-white rounded-[10px] border border-[#d2dcce] p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($article->category)
                        <span class="px-3 py-1 rounded-full bg-[#e9f0e6] text-[#436a56] text-xs font-semibold">
                            {{ $article->category->name }}
                        </span>
                    @endif
                    <x-status-badge :status="$article->status" class="px-3 py-1 font-semibold" />
                </div>

                <h2 class="text-2xl sm:text-3xl font-semibold text-black leading-snug">
                    {{ $article->title }}
                </h2>

                <div class="text-xs text-[#59665e] border-b border-neutral-100 pb-4">
                    Ditulis oleh <strong class="text-[#182a23]">{{ $article->author?->name }}</strong> ({{ $article->author?->email }})
                    &bull; Terakhir diperbarui {{ \App\Support\PortalHelper::formatDateTime($article->updated_at) }}
                </div>

                <p class="text-sm font-medium text-neutral-700 bg-[#f6f7f3] p-4 rounded-[8px] border border-[#e5ebe2]">
                    {{ $article->excerpt }}
                </p>

                @if ($thumbnailUrl)
                    <figure class="space-y-1.5">
                        <img
                            src="{{ $thumbnailUrl }}"
                            alt="{{ $article->title }}"
                            class="w-full max-h-96 object-cover rounded-[10px]"
                        />
                        @if ($article->thumbnail_caption)
                            <figcaption class="text-xs text-neutral-500 italic text-center">
                                {{ $article->thumbnail_caption }}
                            </figcaption>
                        @endif
                    </figure>
                @else
                    <div class="h-48 rounded-[10px] bg-[#e9f0e6] flex items-center justify-center text-[#436a56] gap-2">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                        <span class="text-sm">Tanpa gambar sampul</span>
                    </div>
                @endif

                <div class="article-prose pt-2">
                    {!! $contentHtml !!}
                </div>

                @if ($article->tags)
                    <div class="pt-4 border-t border-neutral-100 text-xs text-[#59665e]">
                        Tag: <span class="font-medium text-[#182a23]">{{ $article->tags }}</span>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-5">
                <div class="bg-[#e9f0e6] rounded-[10px] border border-[#d2dcce] p-5 space-y-4">
                    <h3 class="text-lg font-semibold text-[#182a23]">Keputusan Publikasi</h3>
                    <p class="text-xs text-[#59665e] leading-relaxed">
                        Menyetujui artikel akan langsung mengubah status menjadi <strong>Published</strong> dan menampilkannya di Beranda.
                    </p>

                    <form
                        action="{{ route('admin.articles.approve', $article->id) }}"
                        method="POST"
                        onsubmit="return confirm('Setujui dan terbitkan artikel ini sekarang?')"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            Setujui &amp; Terbitkan
                        </button>
                    </form>
                </div>

                <form
                    action="{{ route('admin.articles.reject', $article->id) }}"
                    method="POST"
                    class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-4"
                >
                    @csrf
                    <h3 class="text-lg font-semibold text-[#182a23]">Kembalikan untuk Revisi</h3>
                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1.5">
                            Catatan Revisi untuk Penulis
                        </label>
                        <textarea
                            name="rejection_note"
                            rows="4"
                            placeholder="Tuliskan poin revisi yang harus diperbaiki penulis..."
                            class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] p-3 text-sm focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                            required
                        >{{ old('rejection_note', $article->rejection_note) }}</textarea>
                        <x-input-error :messages="$errors->get('rejection_note')" class="mt-1" />
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-[8px] bg-amber-700 hover:bg-amber-800 text-white text-sm font-medium transition"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        Kembalikan untuk Revisi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
