@extends('ponpes.layouts.app')
@section('title', 'Dashboard Ponpes')
@section('content')
    @php
        $jumlahLaki = $statSantri->get('L', 0);
        $jumlahPerempuan = $statSantri->get('P', 0);
        $persenLaki = $santri ? $jumlahLaki / $santri * 100 : 0;
        $persenTerdata = $santri ? ($jumlahLaki + $jumlahPerempuan) / $santri * 100 : 0;
    @endphp
    <section class="dashboard-hero">
        <div>
            <p class="hero-date">{{ $tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
            <h1>Assalamu’alaikum, {{ auth('ponpes')->user()->username }}</h1>
            <p>{{ $libur ? 'Hari ini adalah hari libur Ponpes.' : $jadwal->count().' sesi terjadwal hari ini.' }}</p>
        </div>
        <i class="ti ti-building-mosque hero-icon" aria-hidden="true"></i>
    </section>

    <div class="dashboard-stats">
        @foreach ([
            ['Santri terdaftar', $santri, 'users', 'green', 'kelas.index'],
            ['Kelas Ponpes', $kelas, 'layers-subtract', 'blue', 'kelas.data'],
            ['Mapel & kegiatan', $mapel, 'book', 'gold', 'mapel.index'],
            ['Ustadz dan Ustadzah', $pengajar, 'user-check', 'purple', 'pengajar.index'],
        ] as [$label, $value, $icon, $color, $route])
            <a class="card stat-card" href="{{ route('ponpes.'.$route) }}">
                <span class="metric-icon {{ $color }}"><i class="ti ti-{{ $icon }}" aria-hidden="true"></i></span>
                <span><span class="metric-label">{{ $label }}</span><strong>{{ number_format($value, 0, ',', '.') }}</strong></span>
            </a>
        @endforeach
    </div>

    <div class="dashboard-grid">
        <section class="card">
            <div class="panel-heading"><h2><i class="ti ti-users" aria-hidden="true"></i> Statistik Santri</h2></div>
            <div class="santri-stats">
                <div class="donut" style="--male: {{ $persenLaki }}%; --known: {{ $persenTerdata }}%;" aria-hidden="true">
                    <div><strong>{{ $santri }}</strong><small>Santri</small></div>
                </div>
                <dl class="stat-legend">
                    <div><dt><span class="dot male"></span>Laki-laki</dt><dd>{{ $jumlahLaki }}</dd></div>
                    <div><dt><span class="dot female"></span>Perempuan</dt><dd>{{ $jumlahPerempuan }}</dd></div>
                    @if ($santri > $jumlahLaki + $jumlahPerempuan)
                        <div><dt><span class="dot unknown"></span>Belum tercatat</dt><dd>{{ $santri - $jumlahLaki - $jumlahPerempuan }}</dd></div>
                    @endif
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="panel-heading">
                <h2><i class="ti ti-calendar" aria-hidden="true"></i> Jadwal Hari Ini</h2>
                <a href="{{ route('ponpes.jadwal.index') }}">Lihat jadwal</a>
            </div>
            @if ($libur)
                <p class="empty-state">Hari libur Ponpes.</p>
            @else
                <ul class="schedule-list">
                    @forelse ($jadwal as $item)
                        <li>
                            <span class="schedule-time">{{ substr($item->mulai, 0, 5) }}–{{ substr($item->selesai, 0, 5) }}</span>
                            <span><strong>{{ $item->mapel }}</strong><small>{{ $item->kelas }} · {{ $item->guru }}</small></span>
                            <span class="schedule-status {{ $selesai->contains($item->id) ? 'is-done' : '' }}">{{ $selesai->contains($item->id) ? 'Sudah diinput' : 'Belum diinput' }}</span>
                        </li>
                    @empty
                        <li class="empty-state">Belum ada jadwal hari ini.</li>
                    @endforelse
                </ul>
            @endif
        </section>

        <section class="card">
            <div class="panel-heading">
                <h2><i class="ti ti-clipboard-check" aria-hidden="true"></i> Jurnal Terbaru</h2>
                <a href="{{ route('ponpes.presensi') }}">Lihat jurnal</a>
            </div>
            <ul class="rows journal-list">
                @forelse ($jurnalTerbaru as $item)
                    <li><strong>{{ $item->mapel }}</strong><small>{{ $item->kelas }} · {{ $item->guru }} · {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</small>
                        <span>{{ \Illuminate\Support\Str::limit($item->jurnal, 100) }}</span></li>
                @empty
                    <li class="empty-state">Belum ada jurnal mengajar.</li>
                @endforelse
            </ul>
        </section>

        <section class="card">
            <div class="panel-heading"><h2><i class="ti ti-bolt" aria-hidden="true"></i> Akses Cepat</h2></div>
            <div class="quick-links">
                @foreach ([
                    ['Kelola Santri', 'user-plus', 'green', 'kelas.index'],
                    ['Data Kelas', 'layers-subtract', 'blue', 'kelas.data'],
                    ['Jadwal', 'calendar', 'purple', 'jadwal.index'],
                    ['Presensi', 'clipboard-check', 'gold', 'presensi'],
                    ['Laporan', 'chart-bar', 'rose', 'laporan'],
                ] as [$label, $icon, $color, $route])
                    <a class="{{ $color }}" href="{{ route('ponpes.'.$route) }}"><i class="ti ti-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
