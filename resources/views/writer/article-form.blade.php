@extends('layouts.app')

@php
    $isEditing = isset($article) && $article !== null;
    $previewImage = $isEditing && $article->thumbnail
        ? \App\Support\PortalHelper::thumbnailUrl($article->thumbnail)
        : null;
    $user = auth()->user();
@endphp

@section('title', ($isEditing ? 'Edit Artikel' : 'Tulis Artikel').' - RuangBerita')

@section('content')
    <div class="space-y-6">
        {{-- Navigasi --}}
        <div class="flex items-center gap-2">
            <a
                href="{{ route('writer.dashboard') }}"
                class="px-4 py-2 rounded-[6px] text-[#59665e] hover:bg-[#e9f0e6]/60 text-sm font-medium transition"
            >
                Monitoring artikel
            </a>
            <span class="px-4 py-2 rounded-[6px] bg-[#e9f0e6] text-[#436a56] text-sm font-medium">
                {{ $isEditing ? 'Edit artikel' : 'Tulis artikel' }}
            </span>
        </div>

        {{-- Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">
                    {{ $isEditing ? 'Edit Artikel' : 'Tulis Artikel Baru' }}
                </h1>
                <p class="text-sm text-[#59665e] mt-1">
                    Susun artikel menggunakan Rich Text Editor lalu simpan draft atau kirim untuk ditinjau editor.
                </p>
            </div>

            <a
                href="{{ route('writer.dashboard') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-[8px] bg-[#e9f0e6] text-[#436a56] text-sm font-medium hover:bg-[#dce6d8] transition"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Kembali ke monitoring
            </a>
        </div>

        <form
            action="{{ $isEditing ? route('writer.articles.update', $article->id) : route('writer.articles.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            {{-- Konten --}}
            <div class="lg:col-span-8 bg-white rounded-[10px] border border-[#d2dcce] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#182a23]">Konten Artikel</h2>

                <div>
                    <label for="articleTitle" class="block text-xs font-medium text-[#243d32] mb-1.5">
                        Judul artikel
                    </label>
                    <input
                        id="articleTitle"
                        type="text"
                        name="title"
                        value="{{ old('title', $article->title ?? '') }}"
                        placeholder="Masukkan judul berita atau artikel..."
                        class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] px-4 py-2.5 text-sm text-black focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                        required
                    />
                    <x-input-error :messages="$errors->get('title')" class="mt-1" />
                </div>

                <div>
                    <label for="articleExcerpt" class="block text-xs font-medium text-[#243d32] mb-1.5">
                        Ringkasan
                    </label>
                    <textarea
                        id="articleExcerpt"
                        name="excerpt"
                        rows="3"
                        placeholder="Tuliskan ringkasan singkat artikel (maksimal 600 karakter)..."
                        class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] px-4 py-2.5 text-sm text-black focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                        required
                    >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('excerpt')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#243d32] mb-1.5">
                        Gambar sampul
                    </label>
                    <div class="rounded-[10px] border-2 border-dashed border-[#bfd0bc] bg-[#e9f0e6]/60 p-6 text-center space-y-3">
                        <img
                            id="thumbnailPreview"
                            src="{{ $previewImage ?? '' }}"
                            alt="Pratinjau sampul"
                            class="mx-auto max-h-60 rounded-[8px] object-cover {{ $previewImage ? '' : 'hidden' }}"
                        />

                        <div id="thumbnailPlaceholder" class="py-4 text-[#436a56] flex flex-col items-center gap-2 {{ $previewImage ? 'hidden' : '' }}">
                            <svg class="w-8 h-8 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                            <p class="text-sm font-medium">Pilih gambar sampul artikel</p>
                        </div>

                        <div>
                            <label class="inline-block cursor-pointer px-4 py-2 rounded-[8px] bg-white border border-[#ccd6c9] text-xs font-medium text-[#182a23] hover:bg-[#f6f7f3] transition">
                                <span id="thumbnailBtnLabel">{{ $previewImage ? 'Ganti gambar' : 'Pilih gambar' }}</span>
                                <input
                                    id="thumbnailInput"
                                    type="file"
                                    name="thumbnail"
                                    accept="image/png,image/jpeg"
                                    class="hidden"
                                />
                            </label>
                        </div>
                    </div>
                    <p class="text-[11px] text-[#59665e] mt-1.5">JPG atau PNG &bull; Maks. 5 MB</p>
                    <x-input-error :messages="$errors->get('thumbnail')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#243d32] mb-1.5">
                        Keterangan gambar (opsional)
                    </label>
                    <input
                        type="text"
                        name="thumbnail_caption"
                        value="{{ old('thumbnail_caption', $article->thumbnail_caption ?? '') }}"
                        placeholder="Contoh: Dokumentasi ruang redaksi RuangBerita"
                        class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] px-4 py-2.5 text-sm text-black focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                    />
                    <x-input-error :messages="$errors->get('thumbnail_caption')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#243d32] mb-1.5">
                        Isi artikel
                    </label>
                    <x-rich-text-editor name="content" :value="old('content', $article->content ?? '')" />
                    <x-input-error :messages="$errors->get('content')" class="mt-1" />
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-5">
                {{-- Card Publikasi --}}
                <div class="bg-[#e9f0e6] rounded-[10px] border border-[#d2dcce] p-5 space-y-4">
                    <h2 class="text-lg font-semibold text-[#182a23]">Publikasi</h2>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-[#59665e]">Status</span>
                        <x-status-badge :status="$article->status ?? 'draft'" class="px-3 py-1" />
                    </div>

                    <p class="text-xs text-[#59665e] leading-relaxed">
                        Artikel yang dikirim akan ditinjau oleh admin sebelum ditampilkan ke seluruh pembaca.
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <button
                            type="submit"
                            name="action"
                            value="draft"
                            class="w-full py-2.5 rounded-[8px] bg-white border border-[#ccd6c9] text-sm font-medium text-[#182a23] hover:bg-[#f6f7f3] transition"
                        >
                            Simpan draft
                        </button>

                        <button
                            type="button"
                            data-modal-open="previewModal"
                            onclick="openArticlePreview()"
                            class="w-full py-2.5 rounded-[8px] bg-white border border-[#ccd6c9] text-sm font-medium text-[#182a23] hover:bg-[#f6f7f3] transition"
                        >
                            Pratinjau
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="pending"
                            class="w-full py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                        >
                            Kirim untuk review
                        </button>
                    </div>
                </div>

                {{-- Card Detail --}}
                <div class="bg-white rounded-[10px] border border-[#d2dcce] p-5 space-y-4">
                    <h2 class="text-lg font-semibold text-[#182a23]">Detail Artikel</h2>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Penulis</label>
                        <div class="rounded-[8px] bg-[#f6f7f3] border border-[#e5ebe2] px-3.5 py-2 text-sm text-[#243d32]">
                            {{ $user->name }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Kategori</label>
                        @php
                            $selectedCategory = old('category_id', $article->category_id ?? ($categories->first()->id ?? ''));
                        @endphp
                        <select
                            name="category_id"
                            class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] pl-3.5 pr-9 py-2 text-sm text-[#243d32] focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                            required
                        >
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#59665e] mb-1">Tag</label>
                        <input
                            type="text"
                            name="tags"
                            value="{{ old('tags', $article->tags ?? '') }}"
                            placeholder="Teknologi, AI, Redaksi"
                            class="w-full rounded-[8px] border border-[#ccd6c9] bg-[#f6f7f3] pl-3.5 pr-9 py-2 text-sm text-[#243d32] focus:bg-white focus:border-[#436a56] focus:ring-1 focus:ring-[#436a56]"
                        />
                        <p class="text-[11px] text-[#59665e] mt-1">
                            Pisahkan setiap tag dengan koma.
                        </p>
                        <x-input-error :messages="$errors->get('tags')" class="mt-1" />
                    </div>
                </div>

                {{-- Catatan Editor --}}
                @if ($isEditing && ($article->status === 'rejected' || $article->rejection_note))
                    <div class="bg-[#f9e9db] rounded-[10px] border border-[#e7c4a5] p-5 space-y-2.5">
                        <div class="flex items-center gap-2 text-amber-900">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            <h3 class="text-base font-semibold">Catatan Editor</h3>
                        </div>
                        <p class="text-sm text-amber-950 leading-relaxed whitespace-pre-line">
                            {{ $article->rejection_note ?: 'Artikel dikembalikan untuk perbaikan.' }}
                        </p>
                        @if ($article->updated_at)
                            <p class="text-[11px] text-amber-800">
                                Diperbarui: {{ \App\Support\PortalHelper::formatDateTime($article->updated_at) }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </form>
    </div>

    {{-- Modal Pratinjau --}}
    <div id="previewModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 space-y-4 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b pb-3">
                <span class="text-xs font-semibold uppercase text-[#436a56]">
                    Pratinjau Artikel
                </span>
                <button type="button" data-modal-close class="text-xs font-medium text-neutral-600 hover:text-black">
                    Tutup
                </button>
            </div>

            <h2 id="previewTitle" class="text-2xl font-semibold text-black"></h2>
            <p id="previewExcerpt" class="text-sm text-neutral-600"></p>
            <img id="previewModalImg" src="" alt="Pratinjau" class="hidden w-full max-h-72 object-cover rounded-[8px]" />
            <div id="previewContent" class="article-prose pt-2"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('thumbnailInput')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const img = document.getElementById('thumbnailPreview');
        const placeholder = document.getElementById('thumbnailPlaceholder');
        const label = document.getElementById('thumbnailBtnLabel');
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        placeholder?.classList.add('hidden');
        if (label) label.textContent = 'Ganti gambar';
    });

    function openArticlePreview() {
        const title = document.getElementById('articleTitle')?.value || '(Judul belum diisi)';
        const excerpt = document.getElementById('articleExcerpt')?.value || '';
        const content = document.querySelector('[data-tiptap-input]')?.value || '<p>Belum ada isi artikel.</p>';
        const thumbSrc = document.getElementById('thumbnailPreview')?.getAttribute('src') || '';

        document.getElementById('previewTitle').textContent = title;
        document.getElementById('previewExcerpt').textContent = excerpt;
        document.getElementById('previewContent').innerHTML = content;

        const modalImg = document.getElementById('previewModalImg');
        if (thumbSrc) {
            modalImg.src = thumbSrc;
            modalImg.classList.remove('hidden');
        } else {
            modalImg.classList.add('hidden');
        }
    }
</script>
@endpush
