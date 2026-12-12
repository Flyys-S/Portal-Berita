@extends('layouts.app')

@section('title', "{$article->title} - RuangBerita")

@section('content')
    @php
        $currentUser = auth()->user();
        $thumbnailUrl = \App\Support\PortalHelper::thumbnailUrl($article->thumbnail);
        $tagList = $article->tags
            ? array_values(array_filter(array_map('trim', explode(',', $article->tags))))
            : [];
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-[#436a56] hover:underline"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            Kembali ke Beranda
        </a>

        {{-- Heading --}}
        <header class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    @if ($article->category)
                        <a
                            href="{{ route('home', ['category' => $article->category->slug]) }}"
                            class="px-3.5 py-1 rounded-full bg-[#e2ecdf] text-[#436a56] text-xs font-semibold hover:bg-[#d3e2cf] transition"
                        >
                            {{ $article->category->name }}
                        </a>
                    @endif
                    @if ($article->status !== 'published')
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold uppercase">
                            Pratinjau ({{ $article->status }})
                        </span>
                    @endif
                </div>

                <form action="{{ route('articles.bookmark', $article->id) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] text-sm font-medium border transition {{ $isBookmarked ? 'bg-[#436a56] text-white border-[#436a56]' : 'bg-white text-[#182a23] border-[#ccd6c9] hover:bg-[#e9f0e6]' }}"
                    >
                        <svg class="w-4 h-4 {{ $isBookmarked ? 'fill-current' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        {{ $isBookmarked ? 'Tersimpan' : 'Simpan Bacaan' }}
                    </button>
                </form>
            </div>

            <h1 class="text-2xl sm:text-4xl font-semibold text-black leading-tight">
                {{ $article->title }}
            </h1>

            <p class="text-base text-neutral-700 leading-relaxed">{{ $article->excerpt }}</p>

            <div class="pt-4 border-t border-neutral-300 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if ($article->author?->avatar)
                        <img
                            src="{{ asset('storage/'.$article->author->avatar) }}"
                            alt="{{ $article->author->name }}"
                            class="w-11 h-11 rounded-full object-cover"
                        />
                    @else
                        <div class="w-11 h-11 rounded-full bg-[#cad1c8] text-[#182a23] flex items-center justify-center text-sm font-semibold">
                            {{ \App\Support\PortalHelper::initials($article->author?->name) }}
                        </div>
                    @endif
                    <div>
                        <p class="text-sm font-semibold text-black">{{ $article->author?->name }}</p>
                        <p class="text-xs text-neutral-600">
                            {{ \App\Support\PortalHelper::formatDate($article->published_at ?? $article->created_at) }}
                        </p>
                    </div>
                </div>

                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-neutral-700">
                    <svg class="w-4 h-4 text-[#436a56]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>{{ number_format($article->views_count, 0, ',', '.') }} kali dibaca</span>
                </div>
            </div>
        </header>

        {{-- Thumbnail --}}
        <figure class="space-y-2">
            @if ($thumbnailUrl)
                <img
                    src="{{ $thumbnailUrl }}"
                    alt="{{ $article->title }}"
                    class="w-full max-h-[440px] object-cover rounded-[10px]"
                />
            @else
                <div class="w-full h-64 sm:h-80 rounded-[10px] bg-gradient-to-br from-[#d9e4d5] via-[#cad6c6] to-[#b9c8b4] flex flex-col items-center justify-center text-[#355243]">
                    <svg class="w-12 h-12 mb-2 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                    <span class="text-sm font-medium">{{ $article->category?->name ?? 'RuangBerita' }}</span>
                </div>
            @endif
            @if ($article->thumbnail_caption)
                <figcaption class="text-xs text-neutral-600 italic text-center">
                    {{ $article->thumbnail_caption }}
                </figcaption>
            @endif
        </figure>

        {{-- Konten --}}
        <article class="bg-[#e9f0e6] rounded-[12px] p-6 sm:p-10 border border-[#dce6d8]">
            <div class="article-prose max-w-none">
                {!! $contentHtml !!}
            </div>

            @if (count($tagList) > 0)
                <div class="mt-8 pt-5 border-t border-[#cdd9c9] flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-[#182a23]">Tag:</span>
                    @foreach ($tagList as $tag)
                        <a
                            href="{{ route('home', ['search' => $tag]) }}"
                            class="px-3 py-1 rounded-full bg-white border border-[#ccd6c9] text-xs font-medium text-[#436a56] hover:bg-[#f6f8f3]"
                        >
                            #{{ $tag }}
                        </a>
                    @endforeach
                </div>
            @endif
        </article>

        {{-- Komentar --}}
        @if ($article->status === 'published')
            <section class="bg-[#e9f0e6] rounded-[12px] p-6 sm:p-8 border border-[#dce6d8] space-y-6">
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-semibold text-[#182a23]">
                        Komentar Pembaca
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-md bg-[#d1decb] text-[#182a23] text-xs font-semibold">
                        {{ $comments->count() }}
                    </span>
                </div>

                {{-- Form Komentar --}}
                <form
                    action="{{ route('comments.store', $article->id) }}"
                    method="POST"
                    class="bg-white border border-[#ccd6c9] rounded-[12px] p-5 space-y-3"
                >
                    @csrf
                    <p class="text-xs font-medium text-[#182a23]">
                        Tulis komentar sebagai <span class="font-semibold">{{ $currentUser->name }}</span>
                        <span class="capitalize text-[#436a56]">({{ $currentUser->role }})</span>
                    </p>

                    <textarea
                        name="body"
                        rows="3"
                        placeholder="Bagikan pendapat Anda tentang artikel ini..."
                        class="w-full rounded-[8px] bg-[#f6f8f3] border border-[#ccd6c9] p-3.5 text-sm text-black placeholder:text-[#58675e] focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                        required
                    >{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" />

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="px-6 py-2 rounded-[8px] bg-[#436a56] hover:bg-[#365746] text-white text-sm font-medium transition"
                        >
                            Kirim
                        </button>
                    </div>
                </form>

                {{-- Daftar Komentar --}}
                <div class="space-y-4">
                    @if ($comments->isEmpty())
                        <p class="text-sm text-neutral-600 text-center py-4">
                            Belum ada komentar. Jadilah yang pertama berdiskusi!
                        </p>
                    @else
                        @foreach ($comments as $comment)
                            @php
                                $isOwner = $comment->user_id === $currentUser->id;
                                $canDelete = $isOwner || $currentUser->role === 'admin';
                            @endphp
                            <div class="bg-white border border-[#ccd6c9] rounded-[12px] p-5 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        @if ($comment->user?->avatar)
                                            <img
                                                src="{{ asset('storage/'.$comment->user->avatar) }}"
                                                alt="{{ $comment->user->name }}"
                                                class="w-10 h-10 rounded-full object-cover"
                                            />
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-[#e2ecdf] text-[#182a23] flex items-center justify-center text-xs font-semibold shrink-0">
                                                {{ \App\Support\PortalHelper::initials($comment->user?->name) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-sm font-medium text-[#182a23]">
                                                    {{ $comment->user?->name }}
                                                </span>
                                                @if ($isOwner)
                                                    <span class="px-2 py-0.5 rounded bg-[#e2ecdf] text-[#436a56] text-[11px] font-medium">
                                                        Milik Anda
                                                    </span>
                                                @endif
                                                @if ($comment->is_reported)
                                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[11px] font-medium">
                                                        Dilaporkan
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-neutral-500">
                                                {{ \App\Support\PortalHelper::formatDateTime($comment->created_at) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        @if (! $isOwner && ! $comment->is_reported)
                                            <form action="{{ route('comments.report', $comment->id) }}" method="POST">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 text-xs font-medium text-amber-700 hover:text-amber-900"
                                                >
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
                                                    Laporkan
                                                </button>
                                            </form>
                                        @endif

                                        @if ($canDelete)
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-800"
                                                >
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-sm text-neutral-800 leading-relaxed whitespace-pre-line">
                                    {{ $comment->body }}
                                </p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </section>
        @endif

        {{-- Artikel Terkait --}}
        @if ($relatedArticles->isNotEmpty())
            <section class="pt-4 space-y-4">
                <h3 class="text-lg font-semibold text-[#182a23]">Berita Terkait</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($relatedArticles as $item)
                        <a
                            href="{{ route('articles.show', $item->slug) }}"
                            class="bg-[#e9f0e6] rounded-[10px] p-4 border border-[#dce6d8] hover:shadow-sm transition space-y-2"
                        >
                            <span class="text-[11px] font-medium text-[#436a56]">
                                {{ $item->category?->name }}
                            </span>
                            <h4 class="text-sm font-semibold text-black line-clamp-2">
                                {{ $item->title }}
                            </h4>
                            <p class="text-xs text-neutral-600">
                                {{ $item->author?->name }} &bull; {{ \App\Support\PortalHelper::formatDate($item->published_at) }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
