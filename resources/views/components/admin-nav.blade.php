@props(['pendingCount' => null, 'reportedCount' => null])

@php
    $items = [
        [
            'label' => 'Ringkasan',
            'href' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard', 'admin.articles.review'),
        ],
        [
            'label' => 'Kategori',
            'href' => route('admin.categories.index'),
            'active' => request()->routeIs('admin.categories.*'),
        ],
        [
            'label' => 'Pengguna',
            'href' => route('admin.users.index'),
            'active' => request()->routeIs('admin.users.*'),
        ],
        [
            'label' => $reportedCount !== null ? "Moderasi Komentar · {$reportedCount}" : 'Moderasi Komentar',
            'href' => route('admin.comments.index'),
            'active' => request()->routeIs('admin.comments.*'),
        ],
        [
            'label' => 'Log Aktivitas',
            'href' => route('admin.activity-logs.index'),
            'active' => request()->routeIs('admin.activity-logs.*'),
        ],
        [
            'label' => 'Rekap Laporan',
            'href' => route('admin.reports.index'),
            'active' => request()->routeIs('admin.reports.*'),
        ],
    ];
@endphp

<div class="flex flex-wrap items-center gap-2">
    @foreach ($items as $item)
        <a
            href="{{ $item['href'] }}"
            class="px-4 py-2 rounded-[6px] text-sm font-medium transition {{ $item['active'] ? 'bg-[#e9f0e6] text-[#436a56]' : 'text-[#59665e] hover:bg-[#e9f0e6]/60' }}"
        >
            {{ $item['label'] }}
        </a>
    @endforeach
</div>
