@extends('layouts.app')

@section('title', 'Dashboard Penulis - RuangBerita')

@section('content')
    @php
        $activeStatus = $filters['status'] ?? '';
        $activeCategory = $filters['category_id'] ?? '';
        $searchInput = $filters['search'] ?? '';

        $statusTabs = [
            ['key' => '', 'label' => 'Semua'],
            ['key' => 'draft', 'label' => 'Draft'],
            ['key' => 'pending', 'label' => 'Menunggu review'],
            ['key' => 'rejected', 'label' => 'Perlu revisi'],
            ['key' => 'published', 'label' => 'Terbit'],
        ];

        $kpiCards = [
            ['label' => 'Total artikel', 'value' => $stats['total_articles']],
            ['label' => 'Artikel terbit', 'value' => $stats['published_articles']],
            ['label' => 'Total views', 'value' => number_format($stats['total_views'], 0, ',', '.')],
            ['label' => 'Total komentar', 'value' => $stats['total_comments']],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Navigasi --}}
        <div class="flex items-center gap-2">
            <a
                href="{{ route('writer.dashboard') }}"
                class="px-4 py-2 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-sm font-medium"
            >
                Monitoring artikel
            </a>
            <a
                href="{{ route('writer.articles.create') }}"
                class="px-4 py-2 rounded-[6px] text-[#59665e] hover:bg-[#e9f0e6]/60 text-sm font-medium transition"
            >
                Tulis artikel
            </a>
        </div>

        {{-- Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    Dashboard Penulis
                </h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Pantau status, pembaca, dan komentar artikel Anda.
                </p>
            </div>

            <a
                href="{{ route('writer.articles.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tulis artikel
            </a>
        </div>

        {{-- Card Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($kpiCards as $card)
                <div class="bg-[#e9f0e6] rounded-[8px] p-5 border border-[#d9e4d5] space-y-2 card-hover">
                    <p class="text-xs font-medium text-[#59665e]">{{ $card['label'] }}</p>
                    <p class="text-3xl font-semibold text-[#182a23]">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Daftar Artikel --}}
        <section class="bg-white rounded-[10px] border border-[#d2dcce] p-5 sm:p-6 space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <h2 class="text-xl font-semibold text-[#182a23]">Artikel Saya</h2>

                <form action="{{ route('writer.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    @if ($activeStatus !== '')
                        <input type="hidden" name="status" value="{{ $activeStatus }}" />
                    @endif

                    <div class="relative">
                        <svg class="w-4 h-4 text-[#59665e] absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $searchInput }}"
                            placeholder="Cari judul artikel..."
                            class="h-9 pl-9 pr-3 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm w-56 focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                        />
                    </div>

                    <select
                        name="category_id"
                        onchange="this.form.submit()"
                        class="h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9 text-[#243d32] focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                    >
                        <option value="">Kategori: Semua</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $activeCategory === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            {{-- Filter Status --}}
            <div class="flex flex-wrap gap-2">
                @foreach ($statusTabs as $tab)
                    @php
                        $tabUrl = route('writer.dashboard', array_filter([
                            'status' => $tab['key'],
                            'category_id' => $activeCategory,
                            'search' => $searchInput,
                        ]));
                    @endphp
                    <a
                        href="{{ $tabUrl }}"
                        class="px-3.5 py-1.5 rounded-[6px] text-xs font-medium transition {{ $activeStatus === $tab['key'] ? 'bg-[#e9f0e6] text-[#436a56]' : 'bg-[#f6f7f3] text-[#59665e] hover:bg-[#e9f0e6]/60' }}"
                    >
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-md">Artikel</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Diperbarui</th>
                            <th class="px-4 py-3">Views</th>
                            <th class="px-4 py-3">Komentar</th>
                            <th class="px-4 py-3 rounded-r-md">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @if ($articles->isEmpty())
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-[#59665e]">
                                    Belum ada artikel pada filter ini.
                                </td>
                            </tr>
                        @else
                            @foreach ($articles as $article)
                                <tr class="hover:bg-[#f6f7f3]/70">
                                    <td class="px-4 py-3.5 max-w-xs">
                                        <p class="font-medium text-[#182a23] line-clamp-1">
                                            {{ $article->title }}
                                        </p>
                                        <p class="text-xs text-[#59665e]">
                                            {{ $article->category?->name }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-status-badge :status="$article->status" />
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-neutral-600 whitespace-nowrap">
                                        {{ \App\Support\PortalHelper::formatDate($article->updated_at) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs font-medium text-neutral-800">
                                        {{ $article->status === 'published' ? number_format($article->views_count, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs font-medium text-neutral-800">
                                        {{ $article->status === 'published' ? $article->comments_count : '—' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3 text-xs font-medium">
                                            <a href="{{ route('articles.show', $article->slug) }}" class="text-[#436a56] hover:underline">
                                                Lihat
                                            </a>
                                            <a href="{{ route('writer.articles.edit', $article->id) }}" class="text-[#1976d2] hover:underline">
                                                Edit
                                            </a>
                                            @if ($article->status === 'rejected' && $article->rejection_note)
                                                <button
                                                    type="button"
                                                    data-modal-open="noteModal"
                                                    data-note-title="{{ $article->title }}"
                                                    data-note-body="{{ $article->rejection_note }}"
                                                    data-note-edit="{{ route('writer.articles.edit', $article->id) }}"
                                                    onclick="openNoteModal(this)"
                                                    class="text-amber-700 hover:underline"
                                                >
                                                    Catatan
                                                </button>
                                            @endif
                                            <form
                                                action="{{ route('writer.articles.destroy', $article->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus artikel &quot;{{ addslashes($article->title) }}&quot;? Tindakan ini tidak dapat dibatalkan.')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            {{-- Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs text-[#59665e]">
                <span>Menampilkan {{ $articles->count() }} dari {{ $articles->total() }} artikel</span>

                @if ($articles->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if ($articles->onFirstPage())
                            <span class="px-3 py-1.5 rounded-[6px] bg-[#f6f7f3] text-neutral-400 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $articles->previousPageUrl() }}" class="px-3 py-1.5 rounded-[6px] bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3] font-medium transition">Sebelumnya</a>
                        @endif

                        @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                            <a
                                href="{{ $url }}"
                                class="px-3 py-1.5 rounded-[6px] font-medium transition {{ $page == $articles->currentPage() ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3]' }}"
                            >
                                {{ $page }}
                            </a>
                        @endforeach

                        @if ($articles->hasMorePages())
                            <a href="{{ $articles->nextPageUrl() }}" class="px-3 py-1.5 rounded-[6px] bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3] font-medium transition">Selanjutnya</a>
                        @else
                            <span class="px-3 py-1.5 rounded-[6px] bg-[#f6f7f3] text-neutral-400 cursor-not-allowed">Selanjutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        {{-- Komentar Terbaru --}}
        <section class="bg-[#e9f0e6] rounded-[10px] border border-[#d9e4d5] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-[#182a23]">Komentar Terbaru</h2>
                <span class="text-xs font-medium text-[#59665e]">
                    {{ $recentComments->count() }} komentar terbaru
                </span>
            </div>

            @if ($recentComments->isEmpty())
                <p class="text-sm text-[#59665e]">
                    Belum ada komentar pada artikel Anda.
                </p>
            @else
                <div class="space-y-3">
                    @foreach ($recentComments as $comment)
                        <div class="bg-white rounded-[8px] border border-[#d2dcce] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 flex-1">
                                <div class="sm:col-span-4">
                                    <p class="text-sm font-medium text-[#182a23]">
                                        {{ $comment->user?->name }}
                                    </p>
                                    <p class="text-xs text-[#59665e]">
                                        {{ \App\Support\PortalHelper::formatDateTime($comment->created_at) }}
                                    </p>
                                </div>
                                <div class="sm:col-span-8">
                                    <p class="text-xs font-semibold text-[#436a56] line-clamp-1">
                                        {{ $comment->article?->title }}
                                    </p>
                                    <p class="text-sm text-neutral-700 line-clamp-2 mt-0.5">
                                        {{ $comment->body }}
                                    </p>
                                </div>
                            </div>

                            @if ($comment->article)
                                <a
                                    href="{{ route('articles.show', $comment->article->slug) }}"
                                    class="px-3.5 py-2 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-xs font-medium hover:bg-[#d8e4d3] shrink-0 text-center"
                                >
                                    Lihat komentar
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Modal Catatan --}}
    <div id="noteModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4">
            <h3 class="text-lg font-semibold text-[#182a23]">Catatan Revisi Editor</h3>
            <p id="noteModalTitle" class="text-xs font-medium text-[#59665e]"></p>
            <div id="noteModalBody" class="p-4 rounded-[8px] bg-amber-50 border border-amber-200 text-sm text-amber-950 whitespace-pre-line"></div>
            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    data-modal-close
                    class="px-4 py-2 rounded-[6px] bg-neutral-100 text-xs font-medium text-neutral-700"
                >
                    Tutup
                </button>
                <a
                    id="noteModalEditLink"
                    href="#"
                    class="px-4 py-2 rounded-[6px] bg-[#436a56] text-white text-xs font-medium"
                >
                    Edit &amp; Perbaiki Sekarang
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openNoteModal(btn) {
        document.getElementById('noteModalTitle').textContent = 'Artikel: ' + btn.dataset.noteTitle;
        document.getElementById('noteModalBody').textContent = btn.dataset.noteBody;
        document.getElementById('noteModalEditLink').href = btn.dataset.noteEdit;
    }
</script>
@endpush
