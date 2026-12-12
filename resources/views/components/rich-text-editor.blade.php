@props(['name' => 'content', 'value' => '', 'placeholder' => 'Tulis isi artikel di sini...'])

<div class="space-y-1.5" data-editor-wrapper>
    <input type="hidden" name="{{ $name }}" value="{{ $value }}" data-tiptap-input data-editor-input />

    <div class="rounded-[8px] border border-[#ccd6c9] bg-white overflow-hidden">
        {{-- Toolbar --}}
        <div class="flex flex-wrap items-center gap-1 px-3 py-2 bg-[#e9f0e6] border-b border-[#ccd6c9]">
            <button type="button" data-editor-cmd="formatBlock" data-editor-val="P" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Paragraf">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 4v16"/><path d="M17 4v16"/><path d="M19 4H9.5a4.5 4.5 0 0 0 0 9H13"/></svg>
            </button>
            <button type="button" data-editor-cmd="formatBlock" data-editor-val="H2" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Heading 2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h8"/><path d="M4 18V6"/><path d="M12 18V6"/><path d="M21 18h-4c0-4 4-3 4-6 0-1.5-2-2.5-4-1"/></svg>
            </button>
            <button type="button" data-editor-cmd="formatBlock" data-editor-val="H3" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Heading 3">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h8"/><path d="M4 18V6"/><path d="M12 18V6"/><path d="M17.5 10.5c1.7-1 3.5 0 3.5 1.5a2 2 0 0 1-2 2"/><path d="M17 17.5c2 1.5 4 .3 4-1.5a2 2 0 0 0-2-2"/></svg>
            </button>

            <div class="w-px h-5 bg-[#ccd6c9] mx-1"></div>

            <button type="button" data-editor-cmd="bold" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Tebal">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 12h9a4 4 0 0 1 0 8H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h7a4 4 0 0 1 0 8"/></svg>
            </button>
            <button type="button" data-editor-cmd="italic" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Miring">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" x2="10" y1="4" y2="4"/><line x1="14" x2="5" y1="20" y2="20"/><line x1="15" x2="9" y1="4" y2="20"/></svg>
            </button>

            <div class="w-px h-5 bg-[#ccd6c9] mx-1"></div>

            <button type="button" data-editor-cmd="insertUnorderedList" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Daftar Poin">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/></svg>
            </button>
            <button type="button" data-editor-cmd="insertOrderedList" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Daftar Bernomor">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="10" x2="21" y1="6" y2="6"/><line x1="10" x2="21" y1="12" y2="12"/><line x1="10" x2="21" y1="18" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
            </button>
            <button type="button" data-editor-cmd="formatBlock" data-editor-val="BLOCKQUOTE" class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Kutipan">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/></svg>
            </button>
            <button type="button" data-editor-link class="p-2 rounded-md text-xs font-medium transition text-[#243d32] hover:bg-[#dce6d8]" title="Tautan">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
            </button>

            <div class="w-px h-5 bg-[#ccd6c9] mx-1"></div>

            <button type="button" data-editor-cmd="undo" class="p-2 rounded-md text-[#243d32] hover:bg-[#dce6d8]" title="Undo">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
            </button>
            <button type="button" data-editor-cmd="redo" class="p-2 rounded-md text-[#243d32] hover:bg-[#dce6d8]" title="Redo">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 14 5-5-5-5"/><path d="M20 9H9.5A5.5 5.5 0 0 0 4 14.5A5.5 5.5 0 0 0 9.5 20H13"/></svg>
            </button>
        </div>

        {{-- Editor Area --}}
        <div
            contenteditable="true"
            data-editor-area
            data-placeholder="{{ $placeholder }}"
            class="article-prose min-h-[320px] p-4 bg-white focus:outline-none"
        >{!! $value !!}</div>
    </div>

    <div class="flex justify-between text-xs text-[#59665e]">
        <span>Mendukung heading, tebal, miring, daftar, kutipan, dan tautan.</span>
        <span data-editor-word-count>0 kata</span>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.querySelectorAll('[data-editor-wrapper]').forEach((wrapper) => {
            const area = wrapper.querySelector('[data-editor-area]');
            const input = wrapper.querySelector('[data-editor-input]');
            const wordCountEl = wrapper.querySelector('[data-editor-word-count]');
            if (!area || !input) return;

            const sync = () => {
                input.value = area.innerHTML;
                if (wordCountEl) {
                    const text = (area.innerText || '').trim();
                    const words = text ? text.split(/\s+/).length : 0;
                    wordCountEl.textContent = `${words} kata`;
                }
            };

            sync();
            area.addEventListener('input', sync);

            wrapper.querySelectorAll('[data-editor-cmd]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    area.focus();
                    document.execCommand(btn.dataset.editorCmd, false, btn.dataset.editorVal || null);
                    sync();
                });
            });

            wrapper.querySelector('[data-editor-link]')?.addEventListener('click', () => {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (!url || !url.trim()) return;
                area.focus();
                document.execCommand('createLink', false, url.trim());
                sync();
            });
        });
    </script>
    @endpush
@endonce
