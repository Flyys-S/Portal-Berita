@extends('layouts.app', ['initialSearch' => $filters['search'] ?? ''])

@section('title', 'Beranda - RuangBerita')

@section('content')
    @php
        $activeCategory = $filters['category'] ?? '';
        $activeSearch = $filters['search'] ?? '';
    @endphp

    {{-- Filter Aktif --}}
    @if ($activeSearch || $activeCategory)
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 px-4 py-3 rounded-[10px] bg-[#f0ece1] border border-[#e0dacf] text-sm">
            <div class="text-neutral-800">
                Menampilkan berita
                @if ($activeCategory)
                    <span>
                        kategori <strong class="text-[#436a56]">{{ $categories->firstWhere('slug', $activeCategory)?->name ?? $activeCategory }}</strong>
                    </span>
                @endif
                @if ($activeSearch)
                    <span>
                        untuk kata kunci <strong class="text-[#436a56]">"{{ $activeSearch }}"</strong>
                    </span>
                @endif
            </div>
            <a href="{{ route('home') }}" class="text-xs font-medium text-[#436a56] hover:underline">
                Reset filter
            </a>
        </div>
    @endif

    {{-- Hero --}}
    @if ($heroArticle)
        @php
            $heroThumb = \App\Support\PortalHelper::thumbnailUrl($heroArticle->thumbnail);
        @endphp
        <section class="mb-8 bg-[#e9f0e6] rounded-[10px] p-4 sm:p-5 border border-[#dce6d8] card-hover">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <a href="{{ route('articles.show', $heroArticle->slug) }}" class="lg:col-span-6 block overflow-hidden rounded-[10px]">
                    @if ($heroThumb)
                        <img
                            src="{{ $heroThumb }}"
                            alt="{{ $heroArticle->title }}"
                            class="object-cover w-full h-64 sm:h-80 rounded-[10px] hover:scale-[1.01] transition-transform"
                        />
                    @else
                        <div class="bg-gradient-to-br from-[#d9e4d5] via-[#cad6c6] to-[#b9c8b4] flex flex-col items-center justify-center text-[#355243] p-6 select-none w-full h-64 sm:h-80 rounded-[10px]">
                            <svg class="w-10 h-10 mb-2 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                            @if ($heroArticle->category)
                                <span class="text-xs font-medium uppercase tracking-wider opacity-80">
                                    {{ $heroArticle->category->name }}
                                </span>
                            @endif
                        </div>
                    @endif
                </a>

                <div class="lg:col-span-6 flex flex-col justify-between h-full py-2 px-1 sm:px-4 space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-xs">
                            @if ($heroArticle->category)
                                <span class="px-3 py-1 rounded-full bg-[#cad1c8] text-[#182a23] font-medium">
                                    {{ $heroArticle->category->name }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1 text-neutral-600">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                {{ number_format($heroArticle->views_count, 0, ',', '.') }} dilihat
                            </span>
                        </div>

                        <a href="{{ route('articles.show', $heroArticle->slug) }}">
                            <h1 class="text-2xl sm:text-3xl font-semibold text-black hover:text-[#436a56] transition leading-snug">
                                {{ $heroArticle->title }}
                            </h1>
                        </a>

                        <p class="text-sm sm:text-base text-neutral-700 line-clamp-3 leading-relaxed">
                            {{ $heroArticle->excerpt }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#cdd9c9] flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            @if ($heroArticle->author?->avatar)
                                <img
                                    src="{{ asset('storage/'.$heroArticle->author->avatar) }}"
                                    alt="{{ $heroArticle->author->name }}"
                                    class="w-11 h-11 rounded-full object-cover"
                                />
                            @else
                                <div class="w-11 h-11 rounded-full bg-[#cad1c8] text-[#182a23] flex items-center justify-center text-sm font-semibold">
                                    {{ \App\Support\PortalHelper::initials($heroArticle->author?->name) }}
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-black">
                                    {{ $heroArticle->author?->name }}
                                </p>
                                <p class="text-xs text-neutral-600">
                                    {{ \App\Support\PortalHelper::formatDate($heroArticle->published_at) }}
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('articles.show', $heroArticle->slug) }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-black hover:text-[#436a56] transition shrink-0"
                        >
                            Baca Selengkapnya
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Kategori --}}
    <div class="bg-white rounded-[10px] border border-[#e5e2d9] px-4 sm:px-6 mb-6 overflow-x-auto">
        <div class="flex items-center gap-7 min-w-max">
            <a
                href="{{ route('home', array_filter(['search' => $activeSearch])) }}"
                class="py-4 text-sm font-medium border-b-2 transition whitespace-nowrap {{ $activeCategory === '' ? 'border-black text-black' : 'border-transparent text-neutral-600 hover:text-black' }}"
            >
                Semua
            </a>

            @foreach ($categories as $cat)
                <a
                    href="{{ route('home', array_filter(['category' => $cat->slug, 'search' => $activeSearch])) }}"
                    class="py-4 text-sm font-medium border-b-2 transition whitespace-nowrap {{ $activeCategory === $cat->slug ? 'border-black text-black' : 'border-transparent text-neutral-600 hover:text-black' }}"
                >
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Grid Artikel --}}
    @if ($articles->isEmpty())
        <div class="bg-[#e9f0e6] rounded-[10px] p-12 text-center border border-[#dce6d8]">
            <p class="text-lg font-medium text-[#182a23]">Belum ada artikel yang cocok.</p>
            <p class="text-sm text-neutral-600 mt-1">
                Coba pilih kategori lain atau ubah kata kunci pencarian Anda.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($articles as $idx => $article)
                @php
                    $thumb = \App\Support\PortalHelper::thumbnailUrl($article->thumbnail);
                @endphp
                <article
                    style="animation-delay: {{ $idx * 50 }}ms;"
                    class="bg-[#e9f0e6] rounded-[10px] overflow-hidden border border-[#dce6d8] flex flex-col justify-between card-hover animate-fade-up group"
                >
                    <div>
                        <a href="{{ route('articles.show', $article->slug) }}" class="block overflow-hidden rounded-b-[24px]">
                            @if ($thumb)
                                <img
                                    src="{{ $thumb }}"
                                    alt="{{ $article->title }}"
                                    class="object-cover w-full h-52 rounded-b-[24px] transition-transform duration-300 group-hover:scale-[1.03]"
                                />
                            @else
                                <div class="bg-gradient-to-br from-[#d9e4d5] via-[#cad6c6] to-[#b9c8b4] flex flex-col items-center justify-center text-[#355243] p-6 select-none w-full h-52 rounded-b-[24px]">
                                    <svg class="w-10 h-10 mb-2 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                                    @if ($article->category)
                                        <span class="text-xs font-medium uppercase tracking-wider opacity-80">
                                            {{ $article->category->name }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </a>

                        <div class="px-5 pt-3 pb-2 flex items-center justify-between text-xs">
                            @if ($article->category)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#cad1c8] text-[#182a23] font-medium">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1 text-neutral-700 font-medium">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                {{ number_format($article->views_count, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="px-5 pb-4">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                <h2 class="text-lg font-semibold text-black hover:text-[#436a56] transition line-clamp-2 leading-snug">
                                    {{ $article->title }}
                                </h2>
                            </a>
                            <p class="mt-2 text-xs text-neutral-700 line-clamp-2 leading-relaxed">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-4 pt-2 flex items-center gap-2.5">
                        @if ($article->author?->avatar)
                            <img
                                src="{{ asset('storage/'.$article->author->avatar) }}"
                                alt="{{ $article->author->name }}"
                                class="w-7 h-7 rounded-full object-cover"
                            />
                        @else
                            <div class="w-7 h-7 rounded-full bg-[#cad1c8] text-[#182a23] flex items-center justify-center text-[11px] font-semibold shrink-0">
                                {{ \App\Support\PortalHelper::initials($article->author?->name) }}
                            </div>
                        @endif
                        <span class="text-xs font-medium text-neutral-800 truncate">
                            {{ $article->author?->name }} &bull; {{ \App\Support\PortalHelper::formatDate($article->published_at) }}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Paginasi --}}
    @if ($articles->hasPages())
        <div class="mt-8 flex items-center justify-end gap-2 flex-wrap">
            @if ($articles->onFirstPage())
                <span class="px-3.5 py-2 rounded-[10px] bg-[#e9f0e6]/50 text-neutral-400 text-xs font-medium cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $articles->previousPageUrl() }}" class="px-3.5 py-2 rounded-[10px] bg-[#e9f0e6] text-black hover:bg-[#d8e4d3] text-xs font-medium transition">
                    Sebelumnya
                </a>
            @endif

            @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                <a
                    href="{{ $url }}"
                    class="px-3.5 py-2 rounded-[10px] text-xs font-medium transition {{ $page == $articles->currentPage() ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-black hover:bg-[#d8e4d3]' }}"
                >
                    {{ $page }}
                </a>
            @endforeach

            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" class="px-3.5 py-2 rounded-[10px] bg-[#e9f0e6] text-black hover:bg-[#d8e4d3] text-xs font-medium transition">
                    Selanjutnya
                </a>
            @else
                <span class="px-3.5 py-2 rounded-[10px] bg-[#e9f0e6]/50 text-neutral-400 text-xs font-medium cursor-not-allowed">
                    Selanjutnya
                </span>
            @endif
        </div>
    @endif
@endsection
