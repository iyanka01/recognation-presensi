@if($halaman->hasPages())
    <nav class="aksi-panel mt-2 flex flex-wrap items-center gap-3" aria-label="Navigasi halaman">
        @if($halaman->previousPageUrl())<a class="underline" href="{{ $halaman->previousPageUrl() }}">Sebelumnya</a>@endif
        <span>Halaman {{ $halaman->currentPage() }} dari {{ $halaman->lastPage() }}</span>
        @if($halaman->nextPageUrl())<a class="underline" href="{{ $halaman->nextPageUrl() }}">Berikutnya</a>@endif
    </nav>
@endif
