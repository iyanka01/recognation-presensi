@hasSection('back_url')
<div class="flex items-center gap-3 mb-3.5">
    <a aria-label="Kembali" href="@yield('back_url')" class="guru-kembali">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <span class="guru-judul-kembali">@yield('title')</span>
</div>
@endif
