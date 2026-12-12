@extends('layouts.app')

@section('title', 'Profil Saya - RuangBerita')

@section('content')
    @php
        $user = auth()->user();
        $isWriterOrAdmin = in_array($user->role, ['writer', 'admin'], true);
        $hasSettingsError = $errors->hasAny([
            'name', 'username', 'email', 'location', 'bio', 'avatar',
            'current_password', 'password', 'password_confirmation',
        ]);
        $activeTab = $hasSettingsError ? 'settings' : ($initialTab ?? 'info');

        $tabs = [
            ['key' => 'info', 'label' => 'Informasi profil'],
            ['key' => 'bookmarks', 'label' => "Bacaan tersimpan · {$stats['bookmarks_count']}"],
        ];
        if ($isWriterOrAdmin) {
            $tabs[] = ['key' => 'articles', 'label' => 'Artikel saya · '.count($myArticles)];
        }
        $tabs[] = ['key' => 'comments', 'label' => "Komentar saya · {$stats['comments_count']}"];
        $tabs[] = ['key' => 'settings', 'label' => 'Pengaturan akun'];
    @endphp

    <div class="space-y-6">
        {{-- Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">Profil Saya</h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Satu akun untuk membaca, berdiskusi, dan berbagi berita.
                </p>
            </div>
        </div>

        {{-- Card Profil --}}
        <section class="bg-[#e9f0e6] rounded-[10px] p-6 sm:p-8 border border-[#dce6d8] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                @if ($user->avatar)
                    <img
                        src="{{ asset('storage/'.$user->avatar) }}"
                        alt="{{ $user->name }}"
                        class="w-20 h-20 rounded-full object-cover border-2 border-white shrink-0"
                    />
                @else
                    <div class="w-20 h-20 rounded-full bg-[#cad1c8] text-[#182a23] flex items-center justify-center text-xl font-semibold shrink-0">
                        {{ \App\Support\PortalHelper::initials($user->name) }}
                    </div>
                @endif

                <div class="space-y-1.5">
                    <h2 class="text-2xl font-semibold text-[#182a23]">{{ $user->name }}</h2>
                    <p class="text-xs text-[#59665e]">
                        &#64;{{ $user->username }} &bull; Bergabung sejak {{ \App\Support\PortalHelper::formatDate($joinedAt) }}
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="px-3 py-0.5 rounded-full bg-white text-[#436a56] text-xs font-medium border border-[#d2dcce]">
                            Pembaca
                        </span>
                        @if ($isWriterOrAdmin)
                            <span class="px-3 py-0.5 rounded-full bg-white text-[#436a56] text-xs font-medium border border-[#d2dcce]">
                                Penulis
                            </span>
                        @endif
                        @if ($user->role === 'admin')
                            <span class="px-3 py-0.5 rounded-full bg-[#436a56] text-white text-xs font-medium">
                                Admin
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-8">
                <div>
                    <div class="text-2xl font-semibold text-[#243d32]">{{ $stats['bookmarks_count'] }}</div>
                    <div class="text-xs text-[#59665e]">Bacaan tersimpan</div>
                </div>
                @if ($isWriterOrAdmin)
                    <div>
                        <div class="text-2xl font-semibold text-[#243d32]">{{ $stats['published_articles_count'] }}</div>
                        <div class="text-xs text-[#59665e]">Artikel terbit</div>
                    </div>
                @endif
                <div>
                    <div class="text-2xl font-semibold text-[#243d32]">{{ $stats['comments_count'] }}</div>
                    <div class="text-xs text-[#59665e]">Komentar</div>
                </div>

                <a
                    href="{{ route('profile.show', ['tab' => 'settings']) }}"
                    class="px-5 py-2.5 rounded-[6px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                >
                    Edit profil
                </a>
            </div>
        </section>

        {{-- Tab --}}
        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $tab)
                <a
                    href="{{ route('profile.show', ['tab' => $tab['key']]) }}"
                    class="px-4 py-2.5 rounded-[6px] text-sm font-medium transition {{ $activeTab === $tab['key'] ? 'bg-[#e9f0e6] text-[#436a56]' : 'bg-white text-[#59665e] hover:bg-[#f0ece1]' }}"
                >
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Tab Informasi --}}
        @if ($activeTab === 'info')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8 bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-5">
                    <div>
                        <h3 class="text-xl font-medium text-[#243d32]">Informasi Akun</h3>
                        <p class="text-xs text-[#59665e] mt-0.5">
                            Detail akun yang digunakan pada portal RuangBerita.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-medium text-[#59665e] mb-1">Nama lengkap</p>
                            <div class="bg-[#f6f7f3] px-3.5 py-2.5 rounded-[5px] text-sm font-medium text-[#243d32]">
                                {{ $user->name }}
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#59665e] mb-1">Username</p>
                            <div class="bg-[#f6f7f3] px-3.5 py-2.5 rounded-[5px] text-sm font-medium text-[#243d32]">
                                &#64;{{ $user->username }}
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#59665e] mb-1">Email</p>
                            <div class="bg-[#f6f7f3] px-3.5 py-2.5 rounded-[5px] text-sm font-medium text-[#243d32]">
                                {{ $user->email }}
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#59665e] mb-1">Lokasi</p>
                            <div class="bg-[#f6f7f3] px-3.5 py-2.5 rounded-[5px] text-sm font-medium text-[#243d32]">
                                {{ $user->location ?: 'Belum diatur' }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-[#59665e] mb-1">Bio</p>
                        <div class="bg-[#f6f7f3] px-3.5 py-3 rounded-[5px] text-sm text-[#243d32] leading-relaxed">
                            {{ $user->bio ?: 'Belum ada bio singkat.' }}
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-5">
                    <div>
                        <h3 class="text-xl font-medium text-[#243d32]">Ruang Anda</h3>
                        <p class="text-xs text-[#59665e] mt-0.5">
                            Hak akses dan peran akun Anda saat ini.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-[#243d32]">Sebagai pembaca</p>
                        <p class="text-xs text-[#59665e]">
                            Baca berita lengkap, simpan bacaan favorit, dan ikut berdiskusi di kolom komentar.
                        </p>
                    </div>

                    @if ($isWriterOrAdmin)
                        <div class="bg-[#e9f0e6] rounded-[8px] p-4 space-y-3 border border-[#d2dcce]">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#243d32]">Sebagai penulis</span>
                                <span class="text-xs font-semibold text-[#436a56]">Aktif</span>
                            </div>
                            <p class="text-xs text-[#59665e]">
                                Tulis artikel dan pantau status publikasi dari Ruang Penulis.
                            </p>
                            <a
                                href="{{ route('writer.dashboard') }}"
                                class="inline-block px-4 py-2 rounded-[6px] bg-[#436a56] hover:bg-[#355545] text-white text-xs font-medium transition"
                            >
                                Buka ruang penulis
                            </a>
                        </div>
                    @endif

                    @if ($user->role === 'admin')
                        <div class="bg-[#f0ece1] rounded-[8px] p-4 space-y-3 border border-[#e0dacf]">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#243d32]">Panel Admin</span>
                                <span class="text-xs font-semibold text-[#436a56]">Aktif</span>
                            </div>
                            <p class="text-xs text-neutral-600">
                                Tinjau artikel, kelola kategori, moderasi komentar, dan pantau log aktivitas.
                            </p>
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="inline-block px-4 py-2 rounded-[6px] bg-[#436a56] hover:bg-[#355545] text-white text-xs font-medium transition"
                            >
                                Buka panel admin
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Tab Bookmark --}}
        @if ($activeTab === 'bookmarks')
            <div class="bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-4">
                <div>
                    <h3 class="text-xl font-medium text-[#243d32]">Bacaan Tersimpan</h3>
                    <p class="text-xs text-[#59665e]">Pilihan artikel untuk Anda lanjutkan kapan saja.</p>
                </div>

                @if ($bookmarks->isEmpty())
                    <p class="text-sm text-[#59665e] py-6 text-center">
                        Anda belum menyimpan bacaan apa pun.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($bookmarks as $article)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-[8px] bg-[#f6f7f3] border border-[#e5ebe2]">
                                <div class="space-y-1">
                                    <span class="text-xs font-medium text-[#436a56]">
                                        {{ $article->category?->name }}
                                    </span>
                                    <a
                                        href="{{ route('articles.show', $article->slug) }}"
                                        class="block text-base font-semibold text-[#243d32] hover:text-[#436a56]"
                                    >
                                        {{ $article->title }}
                                    </a>
                                    <p class="text-xs text-[#59665e]">
                                        {{ $article->author?->name }} &bull; {{ \App\Support\PortalHelper::formatDate($article->published_at) }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <a
                                        href="{{ route('articles.show', $article->slug) }}"
                                        class="px-3.5 py-2 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-xs font-medium hover:bg-[#dce7d7]"
                                    >
                                        Baca artikel
                                    </a>
                                    <form action="{{ route('articles.bookmark', $article->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                            Hapus simpanan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- Tab Artikel --}}
        @if ($activeTab === 'articles' && $isWriterOrAdmin)
            <div class="bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-medium text-[#243d32]">Artikel Saya</h3>
                        <p class="text-xs text-[#59665e]">Daftar tulisan Anda di RuangBerita.</p>
                    </div>
                    <a
                        href="{{ route('writer.dashboard') }}"
                        class="px-4 py-2 rounded-[6px] bg-[#436a56] text-white text-xs font-medium hover:bg-[#355545]"
                    >
                        Kelola di Ruang Penulis
                    </a>
                </div>

                @if ($myArticles->isEmpty())
                    <p class="text-sm text-[#59665e] py-6 text-center">
                        Anda belum menulis artikel apa pun.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 rounded-l-md">Artikel</th>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Dibaca</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 rounded-r-md">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-100">
                                @foreach ($myArticles as $art)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="font-medium text-[#243d32]">{{ $art->title }}</p>
                                            <p class="text-xs text-[#59665e]">{{ $art->category?->name }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-neutral-600">
                                            {{ \App\Support\PortalHelper::formatDate($art->published_at ?? $art->created_at) }}
                                        </td>
                                        <td class="px-4 py-3 text-xs font-medium">
                                            {{ number_format($art->views_count, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <x-status-badge :status="$art->status" />
                                        </td>
                                        <td class="px-4 py-3">
                                            <a
                                                href="{{ route('articles.show', $art->slug) }}"
                                                class="text-xs font-medium text-[#436a56] hover:underline"
                                            >
                                                Lihat artikel
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        {{-- Tab Komentar --}}
        @if ($activeTab === 'comments')
            <div class="bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-4">
                <div>
                    <h3 class="text-xl font-medium text-[#243d32]">Komentar Saya</h3>
                    <p class="text-xs text-[#59665e]">Riwayat komentar yang pernah Anda tulis.</p>
                </div>

                @if ($myComments->isEmpty())
                    <p class="text-sm text-[#59665e] py-6 text-center">
                        Anda belum mengirim komentar apa pun.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($myComments as $comment)
                            <div class="p-4 rounded-[8px] bg-[#f6f7f3] border border-[#e5ebe2] space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    @if ($comment->article)
                                        <a
                                            href="{{ route('articles.show', $comment->article->slug) }}"
                                            class="text-xs font-semibold text-[#436a56] hover:underline"
                                        >
                                            Pada: {{ $comment->article->title }}
                                        </a>
                                    @else
                                        <span class="text-xs text-neutral-500">Artikel tidak tersedia</span>
                                    @endif

                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                                <p class="text-sm text-[#243d32]">{{ $comment->body }}</p>
                                <p class="text-[11px] text-[#59665e]">
                                    {{ \App\Support\PortalHelper::formatDate($comment->created_at) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- Tab Pengaturan --}}
        @if ($activeTab === 'settings')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <form
                    action="{{ route('profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-4"
                >
                    @csrf
                    @method('PATCH')
                    <h3 class="text-xl font-medium text-[#243d32]">Ubah Informasi Profil</h3>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Username</label>
                        <input
                            type="text"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('username')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Lokasi</label>
                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $user->location) }}"
                            placeholder="Contoh: Bandung, Indonesia"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                        />
                        <x-input-error :messages="$errors->get('location')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Bio Singkat</label>
                        <textarea
                            name="bio"
                            rows="3"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                        >{{ old('bio', $user->bio) }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Foto Profil (JPG/PNG maks 2MB)</label>
                        <input
                            type="file"
                            name="avatar"
                            accept="image/png,image/jpeg"
                            class="w-full text-xs text-neutral-600"
                        />
                        <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                    </div>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                    >
                        Simpan Perubahan
                    </button>
                </form>

                <form
                    action="{{ route('password.update') }}"
                    method="POST"
                    class="bg-white border border-[#d2dcce] rounded-[8px] p-6 space-y-4 h-fit"
                >
                    @csrf
                    @method('PUT')
                    <h3 class="text-xl font-medium text-[#243d32]">Ubah Password</h3>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Password Saat Ini</label>
                        <input
                            type="password"
                            name="current_password"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Password Baru</label>
                        <input
                            type="password"
                            name="password"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="w-full rounded-[8px] border border-[#ccd6c9] px-3.5 py-2 text-sm"
                            required
                        />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                    >
                        Perbarui Password
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
