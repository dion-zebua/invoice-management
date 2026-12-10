<div class="flex flex-col items-center gap-3">

    {{-- Informasi jumlah data --}}
    <div class="text-sm text-gray-500">
        {{ $paginator->firstItem() ?? 0 }}
        - {{ $paginator->lastItem() ?? 0 }}
        dari {{ $paginator->total() }} baris
    </div>

    {{-- Informasi halaman --}}
    <div class="text-sm text-gray-500">
        Hal {{ $paginator->currentPage() }}
        dari {{ $paginator->lastPage() }}
    </div>

    {{-- Tombol Pagination --}}
    <div class="flex items-center gap-2">

        {{-- First --}}
        <a href="{{ $paginator->url(1) }}"
            class="rounded-lg bg-blue-500 px-4 py-2 text-white
            {{ $paginator->onFirstPage() ? 'pointer-events-none opacity-50' : 'hover:bg-blue-600' }}">
            &laquo;
        </a>

        {{-- Previous --}}
        <a href="{{ $paginator->previousPageUrl() ?? '#' }}"
            class="rounded-lg bg-blue-500 px-4 py-2 text-white
            {{ $paginator->onFirstPage() ? 'pointer-events-none opacity-50' : 'hover:bg-blue-600' }}">
            &lsaquo;
        </a>

        {{-- Next --}}
        <a href="{{ $paginator->nextPageUrl() ?? '#' }}"
            class="rounded-lg bg-blue-600 px-4 py-2 text-white
            {{ !$paginator->hasMorePages() ? 'pointer-events-none opacity-50' : 'hover:bg-blue-700' }}">
            &rsaquo;
        </a>

        {{-- Last --}}
        <a href="{{ $paginator->url($paginator->lastPage()) }}"
            class="rounded-lg bg-blue-600 px-4 py-2 text-white
            {{ !$paginator->hasMorePages() ? 'pointer-events-none opacity-50' : 'hover:bg-blue-700' }}">
            &raquo;
        </a>

    </div>
</div>
