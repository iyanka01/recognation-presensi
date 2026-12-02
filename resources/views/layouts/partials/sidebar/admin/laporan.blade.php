@php
    $tipeLaporan = request()->query('tipe', 'siswa');
    $menuLaporan = [
        ['Laporan Siswa', 'users', [
            ['laporan.index', 'laporan.*', 'Presensi Harian Siswa', 'report-analytics', 'siswa'],
            ['laporan-kegiatan.index', 'laporan-kegiatan.*', 'Laporan Kegiatan Khusus', 'file-certificate', null],
            ['rekap-mapel.index', 'rekap-mapel.*', 'Rekap Absen Mapel', 'chart-pie', null],
        ]],
        ['Laporan Guru/Staf', 'user-check', [
            ['laporan.index', 'laporan.*', 'Presensi Harian Guru/Staf', 'report-analytics', 'guru_staff'],
            ['rekap-jam-guru.index', 'rekap-jam-guru.*', 'Rekap Jam Mengajar', 'clock-hour-4', null],
            ['whatsapp-broadcast.index', 'whatsapp-broadcast.*', 'Kirim Pesan WhatsApp', 'brand-whatsapp', null],
        ]],
    ];
    $aktif = fn ($pola, $tipe) => request()->routeIs($pola)
        && ($tipe === null || ($tipe === 'siswa') === ($tipeLaporan === 'siswa'));
@endphp

@foreach($menuLaporan as [$judul, $ikon, $tautan])
    <div x-data="{ open: @js(collect($tautan)->contains(fn ($item) => $aktif($item[1], $item[4]))) }" class="space-y-0.5">
        <button type="button" @click="if (!sidebarOpen) { sidebarOpen = true; open = true } else { open = !open }"
                :aria-expanded="open && sidebarOpen" aria-label="{{ $judul }}"
                class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-[7px]">
            <i class="ti ti-{{ $ikon }} text-lg shrink-0" aria-hidden="true"></i>
            <span x-show="sidebarOpen" class="text-sm font-semibold">{{ $judul }}</span>
            <i x-show="sidebarOpen" class="ti ti-chevron-down ml-auto text-xs" :class="open && 'rotate-180'" aria-hidden="true"></i>
        </button>
        <div x-show="open && sidebarOpen" class="pl-3.5 ml-4 space-y-0.5 border-l-2 border-slate-200 dark:border-slate-800">
            @foreach($tautan as [$nama, $pola, $label, $icon, $tipe])
                <a href="{{ route($nama, $tipe ? ['tipe' => $tipe] : []) }}"
                   @if($aktif($pola, $tipe)) aria-current="page" @endif
                   class="nav-item flex items-center gap-2.5 px-3 py-2 rounded-[7px] text-xs {{ $aktif($pola, $tipe) ? 'nav-active' : '' }}">
                    <i class="ti ti-{{ $icon }} text-base shrink-0" aria-hidden="true"></i>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endforeach

<a href="{{ route('monitoring-kbm.index') }}" aria-label="Monitoring KBM Live"
   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[7px] {{ request()->routeIs('monitoring-kbm.*') ? 'nav-active' : '' }}">
    <i class="ti ti-activity text-lg shrink-0" aria-hidden="true"></i>
    <span x-show="sidebarOpen" class="text-sm font-semibold">Monitoring KBM Live</span>
</a>
