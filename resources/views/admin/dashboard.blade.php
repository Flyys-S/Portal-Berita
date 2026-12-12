@extends('layouts.app')

@section('title', 'Panel Admin - RuangBerita')

@section('content')
    @php
        $activeStatus = $filters['status'] ?? 'pending';
        $activeCategory = $filters['category_id'] ?? '';
        $searchInput = $filters['search'] ?? '';

        $kpiCards = [
            [
                'label' => 'Total artikel',
                'value' => $stats['total_articles'],
                'sub' => "{$stats['published_articles']} terbit · {$stats['pending_articles']} menunggu review",
            ],
            [
                'label' => 'Menunggu review',
                'value' => $stats['pending_articles'],
                'sub' => 'Antrean naskah butuh tinjauan',
            ],
            [
                'label' => 'Pengguna aktif',
                'value' => $stats['total_users'],
                'sub' => "{$stats['writers_count']} penulis · {$stats['readers_count']} pembaca",
            ],
            [
                'label' => 'Total komentar',
                'value' => $stats['total_comments'],
                'sub' => "{$stats['reported_comments']} dilaporkan untuk moderasi",
            ],
        ];
    @endphp

    <div class="space-y-6">
        <x-admin-nav :pending-count="$stats['pending_articles']" :reported-count="$stats['reported_comments']" />

        {{-- Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    Dashboard Admin
                </h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Kelola publikasi, pengguna, dan diskusi pembaca dalam satu tempat.
                </p>
            </div>

            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
            >
                Lihat website
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
            </a>
        </div>

        {{-- Card Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($kpiCards as $card)
                <div class="bg-[#e9f0e6] rounded-[8px] p-5 border border-[#d9e4d5] space-y-1.5 card-hover">
                    <p class="text-xs font-medium text-[#59665e]">{{ $card['label'] }}</p>
                    <p class="text-3xl font-semibold text-[#182a23]">{{ $card['value'] }}</p>
                    <p class="text-[11px] text-[#59665e]">{{ $card['sub'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Tabel Review --}}
        <section class="bg-white rounded-[10px] border border-[#d2dcce] p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-[#182a23]">Review Artikel</h2>
                    <p class="text-xs text-[#59665e] mt-0.5">
                        {{ $stats['pending_articles'] }} artikel menunggu persetujuan sebelum terbit.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.dashboard', array_filter(['status' => 'pending', 'category_id' => $activeCategory, 'search' => $searchInput])) }}"
                        class="px-3 py-1.5 rounded-[6px] text-xs font-medium transition {{ $activeStatus === 'pending' ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#436a56]' }}"
                    >
                        Antrean review
                    </a>
                    <a
                        href="{{ route('admin.dashboard', array_filter(['status' => 'all', 'category_id' => $activeCategory, 'search' => $searchInput])) }}"
                        class="px-3 py-1.5 rounded-[6px] text-xs font-medium transition {{ $activeStatus === 'all' ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#436a56]' }}"
                    >
                        Semua artikel
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3">
                <input type="hidden" name="status" value="{{ $activeStatus }}" />

                <div class="relative flex-1 min-w-[240px]">
                    <svg class="w-4 h-4 text-[#59665e] absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $searchInput }}"
                        placeholder="Cari judul artikel atau nama penulis..."
                        class="w-full h-9 pl-9 pr-3 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                    />
                </div>

                <select
                    name="category_id"
                    onchange="this.form.submit()"
                    class="h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9 text-[#243d32]"
                >
                    <option value="">Kategori: Semua</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $activeCategory === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-md">Artikel</th>
                            <th class="px-4 py-3">Penulis</th>
                            <th class="px-4 py-3">Diperbarui</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 rounded-r-md">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @if ($reviewArticles->isEmpty())
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-[#59665e]">
                                    Tidak ada artikel pada antrean ini.
                                </td>
                            </tr>
                        @else
                            @foreach ($reviewArticles as $article)
                                <tr class="hover:bg-[#f6f7f3]/70">
                                    <td class="px-4 py-3.5 max-w-sm">
                                        <p class="font-medium text-[#182a23] line-clamp-1">{{ $article->title }}</p>
                                        <p class="text-xs text-[#59665e]">{{ $article->category?->name }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs font-medium text-[#182a23]">
                                        {{ $article->author?->name }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-neutral-600 whitespace-nowrap">
                                        {{ \App\Support\PortalHelper::formatDate($article->updated_at) }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-status-badge :status="$article->status" />
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <a
                                                href="{{ route('admin.articles.review', $article->id) }}"
                                                class="px-3 py-1.5 rounded-[6px] bg-[#436a56] hover:bg-[#355545] text-white text-xs font-medium transition"
                                            >
                                                Tinjau artikel
                                            </a>
                                            @if ($article->status === 'pending')
                                                <button
                                                    type="button"
                                                    data-modal-open="rejectModal"
                                                    data-article-title="{{ $article->title }}"
                                                    data-reject-url="{{ route('admin.articles.reject', $article->id) }}"
                                                    onclick="openRejectModal(this)"
                                                    class="text-xs font-medium text-amber-700 hover:underline"
                                                >
                                                    Revisi
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($reviewArticles->hasPages())
                <div class="flex flex-wrap items-center justify-between pt-2 text-xs text-[#59665e]">
                    <span>Menampilkan {{ $reviewArticles->count() }} dari {{ $reviewArticles->total() }} artikel</span>
                    <x-pagination :paginator="$reviewArticles" />
                </div>
            @endif
        </section>

        {{-- Pengguna & Komentar --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Card Pengguna --}}
            <section class="bg-white rounded-[10px] border border-[#d2dcce] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 className="text-lg font-semibold text-[#182a23]" class="text-lg font-semibold text-[#182a23]">Pengguna Terbaru</h2>
                        <p class="text-xs text-[#59665e]">Atur akses dan peran anggota komunitas.</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-[#436a56] hover:underline">
                        Lihat semua
                    </a>
                </div>

                <div class="divide-y divide-neutral-100">
                    @foreach ($recentUsers as $u)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-[#182a23]">{{ $u->name }}</p>
                                <p class="text-xs text-[#59665e]">{{ $u->email }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#e9f0e6] text-[#436a56] text-xs font-medium capitalize">
                                    {{ $u->role }}
                                </span>
                                <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-[#182a23] hover:underline">
                                    Kelola
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Card Komentar --}}
            <section class="bg-[#e9f0e6] rounded-[10px] border border-[#d9e4d5] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-[#182a23]">Moderasi Komentar</h2>
                        <p class="text-xs text-[#59665e]">Tinjau komentar yang dilaporkan pembaca.</p>
                    </div>
                    <a href="{{ route('admin.comments.index') }}" class="text-xs font-medium text-[#436a56] hover:underline">
                        {{ $stats['reported_comments'] }} tertunda
                    </a>
                </div>

                @if ($reportedComments->isEmpty())
                    <p class="text-sm text-[#59665e] py-4 text-center bg-white rounded-[8px] border border-[#d2dcce]">
                        Tidak ada komentar yang dilaporkan saat ini.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($reportedComments as $comment)
                            <div class="bg-white rounded-[8px] border border-[#d2dcce] p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-medium text-[#182a23]">{{ $comment->user?->name }}</span>
                                    <span class="text-[11px] font-medium text-amber-700">Dilaporkan</span>
                                </div>
                                <p class="text-xs text-[#436a56] font-medium line-clamp-1">{{ $comment->article?->title }}</p>
                                <p class="text-sm text-neutral-700 line-clamp-2">&ldquo;{{ $comment->body }}&rdquo;</p>
                                <div class="flex items-center gap-2 pt-1">
                                    <form action="{{ route('admin.comments.keep', $comment->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-xs font-medium hover:bg-[#d8e4d3]">
                                            Pertahankan
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar yang dilaporkan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded-[6px] bg-red-50 text-red-700 text-xs font-medium hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Modal Revisi --}}
    <div id="rejectModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <form id="rejectModalForm" action="#" method="POST" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4">
            @csrf
            <h3 class="text-lg font-semibold text-[#182a23]">
                Kembalikan Artikel untuk Revisi
            </h3>
            <p id="rejectModalTitle" class="text-xs text-[#59665e]"></p>
            <div>
                <label class="block text-xs font-medium text-[#243d32] mb-1">
                    Catatan Revisi untuk Penulis
                </label>
                <textarea
                    name="rejection_note"
                    rows="4"
                    placeholder="Jelaskan bagian yang perlu diperbaiki..."
                    class="w-full rounded-[8px] border border-[#ccd6c9] p-3 text-sm"
                    required
                ></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="px-4 py-2 rounded-[6px] bg-neutral-100 text-xs font-medium">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-[6px] bg-amber-700 text-white text-xs font-medium">
                    Kirim Catatan Revisi
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function openRejectModal(btn) {
        document.getElementById('rejectModalTitle').textContent = btn.dataset.articleTitle;
        document.getElementById('rejectModalForm').action = btn.dataset.rejectUrl;
    }
</script>
@endpush
