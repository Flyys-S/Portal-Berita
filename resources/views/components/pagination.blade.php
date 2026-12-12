@props(['paginator'])

@if ($paginator->hasPages())
    <div class="flex items-center gap-1.5 text-xs flex-wrap">
        @if ($paginator->onFirstPage())
            <span class="px-3 py-1.5 rounded-[6px] bg-[#f6f7f3] text-neutral-400 cursor-not-allowed">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1.5 rounded-[6px] bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3] font-medium transition">Sebelumnya</a>
        @endif

        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            <a
                href="{{ $url }}"
                class="px-3 py-1.5 rounded-[6px] font-medium transition {{ $page == $paginator->currentPage() ? 'bg-[#436a56] text-white' : 'bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3]' }}"
            >
                {{ $page }}
            </a>
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1.5 rounded-[6px] bg-[#e9f0e6] text-[#182a23] hover:bg-[#d8e4d3] font-medium transition">Selanjutnya</a>
        @else
            <span class="px-3 py-1.5 rounded-[6px] bg-[#f6f7f3] text-neutral-400 cursor-not-allowed">Selanjutnya</span>
        @endif
    </div>
@endif
