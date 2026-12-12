@extends('layouts.app')

@section('title', 'Kelola Pengguna - RuangBerita')

@section('content')
    @php
        $currentUser = auth()->user();
        $searchInput = $filters['search'] ?? '';
        $activeRole = $filters['role'] ?? '';
    @endphp

    <div class="space-y-6">
        <x-admin-nav />

        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">Kelola Pengguna</h1>
            <p class="text-sm text-[#59665e] mt-1">
                Atur hak akses akun (reader, writer, atau admin).
            </p>
        </div>

        <div class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-5">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative flex-1 min-w-[240px]">
                    <svg class="w-4 h-4 text-[#59665e] absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $searchInput }}"
                        placeholder="Cari nama, username, atau email..."
                        class="w-full h-9 pl-9 pr-3 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm"
                    />
                </div>

                <select
                    name="role"
                    onchange="this.form.submit()"
                    class="h-9 rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-sm pl-3 pr-9 text-[#243d32]"
                >
                    <option value="">Role: Semua</option>
                    <option value="reader" {{ $activeRole === 'reader' ? 'selected' : '' }}>Reader</option>
                    <option value="writer" {{ $activeRole === 'writer' ? 'selected' : '' }}>Writer</option>
                    <option value="admin" {{ $activeRole === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 rounded-l-md">Pengguna</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Artikel</th>
                            <th class="px-4 py-3">Komentar</th>
                            <th class="px-4 py-3">Bergabung</th>
                            <th class="px-4 py-3 rounded-r-md">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($users as $u)
                            @php
                                $isSelf = $u->id === $currentUser->id;
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-[#182a23]">
                                        {{ $u->name }}
                                        @if ($isSelf)
                                            <span class="ml-2 px-2 py-0.5 rounded bg-[#e9f0e6] text-[#436a56] text-[10px] font-semibold">
                                                Anda
                                            </span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-[#59665e]">{{ $u->email }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono text-[#59665e]">
                                    &#64;{{ $u->username }}
                                </td>
                                <td class="px-4 py-3 text-xs font-medium">{{ $u->articles_count }}</td>
                                <td class="px-4 py-3 text-xs font-medium">{{ $u->comments_count }}</td>
                                <td class="px-4 py-3 text-xs text-neutral-600">
                                    {{ \App\Support\PortalHelper::formatDate($u->created_at) }}
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.users.updateRole', $u->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="role"
                                            onchange="this.form.submit()"
                                            {{ $isSelf ? 'disabled' : '' }}
                                            class="rounded-[6px] border border-[#ccd6c9] bg-[#f6f7f3] text-xs font-medium pl-2.5 pr-8 py-1.5 text-[#182a23] disabled:opacity-60"
                                        >
                                            <option value="reader" {{ $u->role === 'reader' ? 'selected' : '' }}>reader</option>
                                            <option value="writer" {{ $u->role === 'writer' ? 'selected' : '' }}>writer</option>
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="flex justify-end">
                    <x-pagination :paginator="$users" />
                </div>
            @endif
        </div>
    </div>
@endsection
