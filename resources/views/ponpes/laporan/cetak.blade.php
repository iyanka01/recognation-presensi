<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $detail ? 'Rincian Jurnal Mengajar' : ($laporanJam ? 'Rekap Jam Mengajar Ponpes' : 'Laporan Presensi Santri') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/ponpes/print.css') }}">
    <style>
        @page { size: A4 {{ $laporanJam ? 'portrait' : 'landscape' }}; margin: {{ $laporanJam ? '1.2cm' : '1.5cm' }}; }
    </style>
</head>
<body class="{{ $laporanJam ? 'print-portrait' : 'print-landscape' }}">
    <main class="print-document">
        @include('ponpes.laporan.kop')
        <header class="print-title">
            <h2>{{ $detail ? 'Rincian Jurnal & Jam Mengajar Ustadz dan Ustadzah' : ($laporanJam ? 'Laporan Rekapitulasi Jam Mengajar Ustadz dan Ustadzah' : 'Laporan Presensi Santri') }}</h2>
            <p>Periode {{ \Carbon\Carbon::parse($dari)->locale('id')->isoFormat('D MMMM YYYY') }} sampai {{ \Carbon\Carbon::parse($sampai)->locale('id')->isoFormat('D MMMM YYYY') }}</p>
        </header>

        <div class="no-print"><button type="button" onclick="window.print()">Cetak A4 {{ $laporanJam ? 'potret' : 'lanskap' }}</button></div>

        @if ($detail)
            @include('ponpes.laporan.detail-jam')
        @elseif ($laporanJam)
            @include('ponpes.laporan.rekap')
        @elseif ($tanggalMatriks->count() > 14)
            @foreach ($tanggalMatriks->chunk(14) as $tanggalBagian)
                <div class="print-matrix-part">
                    <p class="print-period">Tanggal yang ditampilkan {{ \Carbon\Carbon::parse($tanggalBagian->first())->locale('id')->isoFormat('D MMM YYYY') }} sampai {{ \Carbon\Carbon::parse($tanggalBagian->last())->locale('id')->isoFormat('D MMM YYYY') }}. Total sesi dihitung untuk seluruh periode laporan.</p>
                    @include('ponpes.laporan.matriks', ['tanggalMatriks' => $tanggalBagian])
                </div>
            @endforeach
        @else
            @include('ponpes.laporan.matriks')
        @endif

        @if ($pengaturan?->penandatangan)
            @php($tanggalCetak = today()->locale('id')->isoFormat('D MMMM YYYY'))
            <section class="print-signatures">
                <div>
                    <p>{{ $pengaturan->tempat ? $pengaturan->tempat.', ' : '' }}{{ $tanggalCetak }}</p>
                    <p>{{ $pengaturan->jabatan_penandatangan ?? 'Penandatangan' }},</p>
                    <strong>{{ $pengaturan->penandatangan }}</strong>
                    @if ($pengaturan->nip_penandatangan)<p>NRY/NIP {{ $pengaturan->nip_penandatangan }}</p>@endif
                </div>
            </section>
        @endif
    </main>
</body>
</html>
