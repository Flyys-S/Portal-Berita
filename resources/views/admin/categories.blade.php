@extends('layouts.app')

@section('title', 'Kelola Kategori - RuangBerita')

@section('content')
    <div class="space-y-6">
        <x-admin-nav />

        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold text-[#182a23]">Kelola Kategori</h1>
            <p class="text-sm text-[#59665e] mt-1">
                Tambah, ubah, atau hapus kategori berita (slug dibuat otomatis).
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Form --}}
            <form
                action="{{ route('admin.categories.store') }}"
                method="POST"
                class="lg:col-span-4 bg-[#e9f0e6] rounded-[10px] border border-[#d2dcce] p-5 space-y-4"
            >
                @csrf
                <h2 class="text-lg font-semibold text-[#182a23]">Tambah Kategori Baru</h2>
                <div>
                    <label class="block text-xs font-medium text-[#243d32] mb-1">
                        Nama Kategori
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Politik, Sains, Kuliner"
                        class="w-full rounded-[8px] border border-[#ccd6c9] bg-white px-3.5 py-2 text-sm"
                        required
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-[8px] bg-[#436a56] hover:bg-[#355545] text-white text-sm font-medium transition"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    Tambah Kategori
                </button>
            </form>

            {{-- Tabel --}}
            <div class="lg:col-span-8 bg-white rounded-[10px] border border-[#d2dcce] p-5">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#e9f0e6] text-[#243d32] text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 rounded-l-md">Nama Kategori</th>
                                <th class="px-4 py-3">Slug</th>
                                <th class="px-4 py-3">Jumlah Artikel</th>
                                <th class="px-4 py-3 rounded-r-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @foreach ($categories as $cat)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-[#182a23]">
                                        <span data-cat-label="{{ $cat->id }}">{{ $cat->name }}</span>

                                        <form
                                            action="{{ route('admin.categories.update', $cat->id) }}"
                                            method="POST"
                                            data-cat-form="{{ $cat->id }}"
                                            class="hidden flex items-center gap-2"
                                        >
                                            @csrf
                                            @method('PUT')
                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ $cat->name }}"
                                                class="rounded-[6px] border border-[#ccd6c9] px-2.5 py-1 text-sm"
                                                required
                                            />
                                            <button type="submit" class="p-1.5 rounded bg-[#436a56] text-white" title="Simpan">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                            </button>
                                            <button type="button" onclick="toggleCategoryEdit({{ $cat->id }}, false)" class="p-1.5 rounded bg-neutral-200 text-neutral-700" title="Batal">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3 text-xs font-mono text-[#59665e]">
                                        {{ $cat->slug }}
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium">
                                        {{ $cat->articles_count }} artikel
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3 text-xs font-medium">
                                            <button
                                                type="button"
                                                onclick="toggleCategoryEdit({{ $cat->id }}, true)"
                                                class="inline-flex items-center gap-1 text-[#1976d2] hover:underline"
                                            >
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                                Ubah
                                            </button>
                                            <form
                                                action="{{ route('admin.categories.destroy', $cat->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($cat->name) }}&quot;?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:underline">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleCategoryEdit(id, show) {
        const label = document.querySelector(`[data-cat-label="${id}"]`);
        const form = document.querySelector(`[data-cat-form="${id}"]`);
        if (!label || !form) return;
        label.classList.toggle('hidden', show);
        form.classList.toggle('hidden', !show);
    }
</script>
@endpush
