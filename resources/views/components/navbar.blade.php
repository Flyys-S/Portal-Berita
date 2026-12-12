@props(['initialSearch' => ''])

@php
    $user = auth()->user();
    $isWriterOrAdmin = $user && in_array($user->role, ['writer', 'admin'], true);
    $isAdmin = $user && $user->role === 'admin';
@endphp

<header class="sticky top-0 z-40 bg-[#f0ece1] border-b border-[#e0dacf]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        {{-- Brand & Menu --}}
        <div class="flex items-center gap-6 lg:gap-10">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <img
                    src="{{ asset('images/logo-book.svg') }}"
                    alt="Logo RuangBerita"
                    class="w-8 h-8"
                />
                <span class="text-[22px] font-semibold text-[#436a56] tracking-tight">
                    RuangBerita
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-[15px] font-medium">
                <a
                    href="{{ route('home') }}"
                    class="py-1.5 border-b-2 transition-colors {{ request()->routeIs('home', 'articles.show') ? 'border-black text-black' : 'border-transparent text-neutral-700 hover:text-black' }}"
                >
                    Beranda
                </a>

                @if ($isWriterOrAdmin)
                    <a
                        href="{{ route('writer.dashboard') }}"
                        class="py-1.5 border-b-2 transition-colors {{ request()->routeIs('writer.*') ? 'border-black text-black' : 'border-transparent text-neutral-700 hover:text-black' }}"
                    >
                        Ruang Penulis
                    </a>
                @endif

                @if ($isAdmin)
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="py-1.5 border-b-2 transition-colors {{ request()->routeIs('admin.*') ? 'border-black text-black' : 'border-transparent text-neutral-700 hover:text-black' }}"
                    >
                        Panel Admin
                    </a>
                @endif
            </nav>
        </div>

        {{-- Pencarian --}}
        <form action="{{ route('home') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
            <div class="relative w-full">
                <svg class="w-4 h-4 text-[#5d5d5d] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $initialSearch }}"
                    placeholder="Cari artikel atau berita..."
                    class="w-full h-10 pl-10 pr-4 rounded-[10px] bg-[#e4e4e4]/80 border border-[#bcbcbc] text-sm text-black placeholder:text-[#5d5d5d] focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56] transition"
                />
            </div>
        </form>

        {{-- Profil Dropdown --}}
        <div class="flex items-center gap-3">
            @if ($user)
                <div class="relative" data-dropdown>
                    <button
                        type="button"
                        data-dropdown-toggle
                        class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-[10px] hover:bg-[#e5dfd1] transition text-left"
                    >
                        @if ($user->avatar)
                            <img
                                src="{{ asset('storage/'.$user->avatar) }}"
                                alt="{{ $user->name }}"
                                class="w-9 h-9 rounded-full object-cover border border-[#bcbcbc]"
                            />
                        @else
                            <div class="w-9 h-9 rounded-full bg-[#cad1c8] text-[#182a23] flex items-center justify-center text-xs font-semibold">
                                {{ \App\Support\PortalHelper::initials($user->name) }}
                            </div>
                        @endif
                        <div class="hidden sm:block leading-tight">
                            <div class="text-sm font-medium text-black max-w-[140px] truncate">
                                {{ $user->name }}
                            </div>
                            <div class="text-[11px] text-[#436a56] capitalize font-medium">
                                {{ $user->role }}
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-neutral-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <div
                        data-dropdown-menu
                        class="hidden absolute right-0 mt-2 w-56 rounded-xl bg-white border border-[#e0dacf] shadow-lg py-1.5 z-50 animate-scale-in"
                    >
                        <div class="px-4 py-2 border-b border-neutral-100 sm:hidden">
                            <p class="text-sm font-medium text-black truncate">{{ $user->name }}</p>
                            <p class="text-xs text-[#436a56] capitalize">{{ $user->role }}</p>
                        </div>

                        <a
                            href="{{ route('profile.show') }}"
                            class="flex items-center gap-2.5 px-4 py-2 text-sm text-neutral-800 hover:bg-[#e9f0e6] transition"
                        >
                            <svg class="w-4 h-4 text-[#436a56]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Profil Saya
                        </a>

                        <a
                            href="{{ route('profile.show', ['tab' => 'bookmarks']) }}"
                            class="flex items-center gap-2.5 px-4 py-2 text-sm text-neutral-800 hover:bg-[#e9f0e6] transition"
                        >
                            <svg class="w-4 h-4 text-[#436a56]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                            Bacaan Tersimpan
                        </a>

                        <div class="my-1 border-t border-neutral-100"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition text-left"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Tombol Menu Mobile --}}
            <button
                type="button"
                data-mobile-menu-toggle
                class="md:hidden p-2 rounded-lg text-neutral-700 hover:bg-[#e5dfd1]"
                aria-label="Toggle Menu"
            >
                <svg data-icon-open class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                <svg data-icon-close class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Menu Mobile --}}
    <div data-mobile-menu class="hidden md:hidden border-t border-[#e0dacf] bg-[#f0ece1] px-4 py-4 space-y-3">
        <form action="{{ route('home') }}" method="GET">
            <div class="relative">
                <svg class="w-4 h-4 text-[#5d5d5d] absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $initialSearch }}"
                    placeholder="Cari artikel atau berita..."
                    class="w-full h-10 pl-10 pr-4 rounded-[10px] bg-white border border-[#bcbcbc] text-sm"
                />
            </div>
        </form>

        <div class="flex flex-col gap-1.5 text-sm font-medium">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-[#e5dfd1]">
                Beranda
            </a>
            @if ($isWriterOrAdmin)
                <a href="{{ route('writer.dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-[#e5dfd1]">
                    Ruang Penulis
                </a>
            @endif
            @if ($isAdmin)
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-[#e5dfd1]">
                    Panel Admin
                </a>
            @endif
        </div>
    </div>
</header>
