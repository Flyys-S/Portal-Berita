@extends('layouts.app')

@section('title', 'Moderasi Komentar - RuangBerita')

@section('content')
    @php
        $searchInput = $filters['search'] ?? '';
        $activeFilter = $filters['filter'] ?? 'reported';
    @endphp

    <div class="space-y-6">
        <x-admin-nav :reported-count="$reportedCount" />

        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">Moderasi Komentar</h1>
            <p class="text-sm text-[#59665e] mt-1">
                Tinjau komentar yang dilaporkan pembaca lalu pilih Pertahankan atau Hapus.
            </p>
        </div>

        <div class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.comments.index', array_filter(['filter' => 'reported', 'search' => $searchInput])) }}"
                        class="px-3.5 py-1.5 rounded-[6px] text-xs font-medium transition {{ $activeFilter === 'reported' ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#436a56]' }}"
                    >
                        Dilaporkan ({{ $reportedCount }})
                    </a>
                    <a
                        href="{{ route('admin.comments.index', array_filter(['filter' => 'all', 'search' => $searchInput])) }}"
                        class="px-3.5 py-1.5 rounded-[6px] text-xs font-medium transition {{ $activeFilter === 'all' ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#436a56]' }}"
                    >
                        Semua Komentar
                    </a>
                </div>

                <form action="{{ route('admin.comments.index') }}" method="GET" class="relative min-w-[240px]">
                    <input type="hidden" name="filter" value="{{ $activeFilter }}" />
                    <svg class="w-4 h-4 text-[#59665e] absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $searchInput }}"
                        placeholder="Cari isi komentar atau penulis..."
                        class="w-full h-9 pl-9 pr-3 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm"
                    />
                </form>
            </div>

            @if ($comments->isEmpty())
                <div class="py-10 text-center text-sm text-[#59665e] bg-[#f6f7f3] rounded-[8px]">
                    Tidak ada komentar pada filter ini.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($comments as $comment)
                        <div class="p-4 rounded-[8px] border border-[#d2dcce] bg-[#f6f7f3] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-[#182a23]">
                                        {{ $comment->user?->name }}
                                    </span>
                                    <span class="text-xs text-[#59665e]">
                                        ({{ $comment->user?->email }})
                                    </span>
                                    @if ($comment->is_reported)
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[11px] font-semibold">
                                            Dilaporkan
                                        </span>
                                    @endif
                                </div>

                                @if ($comment->article)
                                    <a
                                        href="{{ route('articles.show', $comment->article->slug) }}"
                                        class="inline-block text-xs font-medium text-[#436a56] hover:underline"
                                    >
                                        Artikel: {{ $comment->article->title }}
                                    </a>
                                @endif

                                <p class="text-sm text-neutral-800">{{ $comment->body }}</p>
                                <p class="text-[11px] text-[#59665e]">
                                    {{ \App\Support\PortalHelper::formatDateTime($comment->created_at) }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($comment->is_reported)
                                    <form action="{{ route('admin.comments.keep', $comment->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-2 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-xs font-medium hover:bg-[#d8e4d3]">
                                            Pertahankan
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3.5 py-2 rounded-[6px] bg-red-600 hover:bg-red-700 text-white text-xs font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($comments->hasPages())
                <div class="flex justify-end">
                    <x-pagination :paginator="$comments" />
                </div>
            @endif
        </div>
    </div>
@endsection
