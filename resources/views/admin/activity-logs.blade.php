@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem - RuangBerita')

@section('content')
    @php
        $searchInput = $filters['search'] ?? '';
        $activeAction = $filters['action'] ?? '';
        $pdfUrl = $activeAction
            ? route('admin.activity-logs.pdf', ['action' => $activeAction])
            : route('admin.activity-logs.pdf');
    @endphp

    <div class="space-y-6">
        <x-admin-nav />

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    Log Aktivitas Sistem
                </h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Pantau riwayat login, pengelolaan artikel, perubahan role, dan moderasi sistem.
                </p>
            </div>

            <a
                href="{{ $pdfUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                Export PDF
            </a>
        </div>

        <div class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-5">
            <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative flex-1 min-w-[240px]">
                    <svg class="w-4 h-4 text-[#59665e] absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $searchInput }}"
                        placeholder="Cari deskripsi aktivitas atau nama pengguna..."
                        class="w-full h-9 pl-9 pr-3 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm"
                    />
                </div>

                <select
                    name="action"
                    onchange="this.form.submit()"
                    class="h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9 text-[#243d32]"
                >
                    <option value="">Aksi: Semua</option>
                    @foreach ($actionTypes as $type)
                        <option value="{{ $type }}" {{ $activeAction === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-md">Waktu</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Aksi</th>
                            <th class="px-4 py-3 rounded-r-md">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @if ($logs->isEmpty())
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-[#59665e]">
                                    Belum ada catatan aktivitas yang cocok.
                                </td>
                            </tr>
                        @else
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="px-4 py-3 text-xs text-neutral-600 whitespace-nowrap">
                                        {{ \App\Support\PortalHelper::formatDateTime($log->created_at) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-xs font-semibold text-[#182a23]">
                                            {{ $log->user?->name ?? 'Sistem' }}
                                        </p>
                                        @if ($log->user?->role)
                                            <p class="text-[11px] text-[#59665e] capitalize">
                                                {{ $log->user->role }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-1 rounded bg-[#e9f0e6] text-[#436a56] text-xs font-mono">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-neutral-800">
                                        {{ $log->description }}
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="flex justify-end">
                    <x-pagination :paginator="$logs" />
                </div>
            @endif
        </div>
    </div>
@endsection
