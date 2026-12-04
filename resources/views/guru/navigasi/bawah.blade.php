@php
    $menuGuru = [
        ['dashboard', 'Beranda', ['dashboard'], 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['guru.presensi.index', 'Presensi', ['guru.presensi.*', 'guru.face-scan'], 'M8 4H5a1 1 0 0 0-1 1v3m12-4h3a1 1 0 0 1 1 1v3M4 16v3a1 1 0 0 0 1 1h3m12-4v3a1 1 0 0 1-1 1h-3M9 12l2 2 4-4'],
        ['absensi-mapel.index', 'Absen Mapel', ['absensi-mapel.*', 'guru.ponpes.*'], 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ['guru.rekap-kehadiran.index', 'Rekap', ['guru.rekap-kehadiran.*', 'rekap-mapel.*'], 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['guru.akun', 'Akun', ['guru.akun*', 'guru.password*'], 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
@endphp
<nav class="guru-portal-nav" aria-label="Navigasi Portal Guru">
    <div class="guru-portal-nav-inner">
        @foreach($menuGuru as [$route, $label, $patterns, $path])
            <a href="{{ route($route) }}" class="guru-portal-tab"
               @if(request()->routeIs(...$patterns)) aria-current="page" @endif>
                <span class="guru-portal-tab-icon">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                    </svg>
                </span>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</nav>
