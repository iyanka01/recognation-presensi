<header class="guru-portal-header">
    <div class="guru-portal-header-inner">
        <a class="guru-portal-brand" href="{{ route('siswa.dashboard') }}">
            <span class="guru-portal-mark" aria-hidden="true">
                @if(!empty($globalLembaga->logo))
                    <img src="{{ Storage::url($globalLembaga->logo) }}" alt="" width="36" height="36">
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m3 9 9-6 9 6M5 10v10h14V10M9 20v-5h6v5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </span>
            <span><strong>Portal Siswa</strong><small>{{ $appTitleSiswa }}</small></span>
        </a>
        @include('partials.portal-tema')
    </div>
</header>
