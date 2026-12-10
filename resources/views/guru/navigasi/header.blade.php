<header class="guru-portal-header">
    <div class="guru-portal-header-inner">
        <a class="guru-portal-brand" href="{{ route('dashboard') }}">
            <span class="guru-portal-mark" aria-hidden="true">
                @if($globalLembaga?->logo ?? null)
                    <img src="{{ asset('storage/'.$globalLembaga->logo) }}" alt="" width="36" height="36">
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m3 9 9-6 9 6M5 10v10h14V10M9 20v-5h6v5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </span>
            <span><strong>Portal Guru</strong>
                @if(!empty($globalLembaga->nama_yayasan))
                    <small>{{ $globalLembaga->nama_yayasan }}</small>
                @endif
            </span>
        </a>
        <div class="portal-header-actions">
        @include('partials.portal-tema')
        <a class="guru-portal-information" href="{{ route('guru.informasi.index') }}" aria-label="Pengumuman dan informasi"
           @if(request()->routeIs('guru.informasi.*')) aria-current="page" @endif>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        </div>
    </div>
</header>
