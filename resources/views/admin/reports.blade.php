@extends('layouts.app')

@section('title', 'Rekap Publikasi & Performa Artikel - RuangBerita')

@section('content')
    @php
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';
        $categoryId = $filters['category_id'] ?? '';
        $status = $filters['status'] ?? '';

        $pdfParams = array_filter([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'category_id' => $categoryId,
            'status' => $status,
        ]);
        $pdfUrl = route('admin.reports.pdf', $pdfParams);

        $kpiCards = [
            ['label' => 'Total artikel', 'value' => $summary['total_articles']],
            ['label' => 'Artikel terbit', 'value' => $summary['published_articles']],
            ['label' => 'Total views', 'value' => number_format($summary['total_views'], 0, ',', '.')],
            ['label' => 'Total komentar', 'value' => number_format($summary['total_comments'], 0, ',', '.')],
            ['label' => 'Total simpanan', 'value' => number_format($summary['total_bookmarks'], 0, ',', '.')],
        ];
    @endphp

    <div class="space-y-6">
        <x-admin-nav />

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    Rekap Publikasi &amp; Performa Artikel
                </h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Pantau kinerja artikel berdasarkan periode, kategori, dan status lalu cetak sebagai laporan PDF.
                </p>
            </div>

            <a
                href="{{ $pdfUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition shadow-sm"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                Export PDF
            </a>
        </div>

        {{-- Card Statistik --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($kpiCards as $card)
                <div class="bg-[#e9f0e6] rounded-[8px] p-4 border border-[#d9e4d5] card-hover space-y-1">
                    <p class="text-xs font-medium text-[#59665e]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-semibold text-[#182a23]">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Tabel --}}
        <section class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-5">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-[#59665e] mb-1">Dari Tanggal</label>
                    <input
                        type="date"
                        name="start_date"
                        value="{{ $startDate }}"
                        onchange="this.form.submit()"
                        class="w-full h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9"
                    />
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#59665e] mb-1">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="end_date"
                        value="{{ $endDate }}"
                        onchange="this.form.submit()"
                        class="w-full h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9"
                    />
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#59665e] mb-1">Kategori</label>
                    <select
                        name="category_id"
                        onchange="this.form.submit()"
                        class="w-full h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#59665e] mb-1">Status</label>
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        class="w-full h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9"
                    >
                        <option value="">Semua Status</option>
                        <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Terbit</option>
                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu review</option>
                        <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Perlu revisi</option>
                        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="h-9 inline-flex items-center justify-center gap-1.5 px-3 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-xs font-medium hover:bg-[#dce6d8] transition"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                    Reset Filter
                </a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-md">Judul Artikel</th>
                            <th class="px-4 py-3">Penulis</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Views</th>
                            <th class="px-4 py-3 text-right">Komentar</th>
                            <th class="px-4 py-3 text-right">Simpanan</th>
                            <th class="px-4 py-3 rounded-r-md">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @if ($articles->isEmpty())
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-[#59665e]">
                                    Tidak ada data artikel pada filter ini.
                                </td>
                            </tr>
                        @else
                            @foreach ($articles as $article)
                                <tr class="hover:bg-[#f6f7f3]/70">
                                    <td class="px-4 py-3 font-medium text-[#182a23] max-w-xs">
                                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-[#436a56] line-clamp-1">
                                            {{ $article->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-neutral-700">{{ $article->author?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-xs text-neutral-700">{{ $article->category?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <x-status-badge :status="$article->status" />
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold text-right">
                                        {{ number_format($article->views_count, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium text-right">{{ $article->comments_count }}</td>
                                    <td class="px-4 py-3 text-xs font-medium text-right">{{ $article->bookmarks_count }}</td>
                                    <td class="px-4 py-3 text-xs text-neutral-600 whitespace-nowrap">
                                        {{ \App\Support\PortalHelper::formatDate($article->published_at ?? $article->created_at) }}
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($articles->hasPages())
                <div class="flex justify-end">
                    <x-pagination :paginator="$articles" />
                </div>
            @endif
        </section>
    </div>
@endsection
