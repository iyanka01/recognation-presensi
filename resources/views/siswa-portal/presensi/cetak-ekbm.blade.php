<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kehadiran EKBM</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.2cm 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 15px;
            font-size: 12px;
            line-height: 1.4;
        }
        .no-print {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #cbd5e1;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.2s;
        }
        .btn-primary {
            background-color: #0284c7;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #0369a1;
        }
        .btn-secondary {
            background-color: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            background-color: #e2e8f0;
        }

        /* Kop Surat */
        .kop-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2.5px solid #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .kop-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }
        .kop-text {
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }
        .kop-text h2 {
            font-size: 13px;
            margin: 1px 0;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .kop-text h1 {
            font-size: 15px;
            margin: 2px 0;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .kop-text p {
            margin: 2px 0 0 0;
            font-size: 10.5px;
            color: #222;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            margin: 18px 0 22px 0;
        }
        .doc-title h3 {
            font-size: 14px;
            margin: 0;
            font-weight: 900;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .doc-title p {
            font-size: 11.5px;
            margin: 4px 0 0 0;
            font-weight: bold;
            color: #333;
        }

        /* Tabel Presensi */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 40px;
        }
        table.data-table th, 
        table.data-table td {
            border: 1px solid #444;
            padding: 6px 8px;
        }
        table.data-table th {
            background-color: #d1d5db;
            color: #000;
            font-weight: bold;
            text-align: center;
            text-transform: capitalize;
        }
        table.data-table td.center {
            text-align: center;
        }

        table.data-table.has-attendance-summary {
            margin-bottom: 12px;
        }
        .identitas-cetak {
            width: fit-content;
            max-width: 100%;
            margin: 0 0 8px;
            border-collapse: collapse;
            border: 1px solid #000;
            color: #000;
            font-size: 11px;
            line-height: 1.25;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .identitas-cetak :is(th, td) {
            padding: 4px 6px;
            border-bottom: 1px solid #000;
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
        }
        .identitas-cetak th { white-space: nowrap; }
        .identitas-cetak .label-identitas { display: flex; justify-content: space-between; gap: .4em; }
        .identitas-cetak th:nth-child(3) { border-left: 1px solid #000; }
        .identitas-cetak tr:first-child td:first-of-type { font-weight: bold; }
        @media screen and (max-width: 480px) {
            .identitas-cetak :is(th, td) { padding: 5px 4px; }
        }
        .attendance-summary {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .attendance-summary table {
            margin: 0 auto 0 0;
            width: 164px;
            border-collapse: collapse;
            font-size: 10.5px;
            line-height: 1.3;
            break-inside: avoid;
        }
        .attendance-summary th,
        .attendance-summary td {
            padding: 4px 8px;
            border: 1px solid #9ca3af;
            text-align: left;
        }
        .attendance-summary thead th {
            background: #f1f5f9;
        }
        .attendance-summary tbody th {
            font-weight: normal;
        }
        .attendance-summary tr > :last-child {
            text-align: right;
        }

        /* Tanda Tangan */
        .signature-section {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .sig-space {
            height: 70px;
        }
        .detail-signatures table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .detail-signatures td {
            padding: 0 8px;
            vertical-align: top;
            text-align: center;
            overflow-wrap: anywhere;
        }
        .detail-signatures p {
            margin: 0;
        }
        .detail-signatures .signature-date {
            width: 50%;
            margin: 0 0 6px auto;
            text-align: center;
        }
        .detail-signatures .signature-name {
            width: 85%;
            max-width: 210px;
            margin: 0 auto;
            padding-top: 4px;
            border-top: 1px solid #64748b;
            font-weight: bold;
        }
        .detail-signatures .signature-id {
            margin-top: 2px;
            font-size: 10.5px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            table.data-table th {
                background-color: #e5e7eb !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body onload="window.print()">

    {{-- Tombol Navigasi / Cetak Layar --}}
    <div class="no-print">
        <a href="javascript:history.back()" class="btn btn-secondary">
            ← Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Cetak Dokumen
        </button>
    </div>

    {{-- KOP SURAT STANDAR --}}
    @php
        $departemenSiswa = $siswa->kelas?->departemen;
        $cetakPortal = !($detailRekap ?? false);
        $awalCetak = \Carbon\Carbon::parse($dari)->locale('id');
        $akhirCetak = \Carbon\Carbon::parse($sampai)->locale('id');
        $semesterAwal = $awalCetak->month >= 7 ? 'Ganjil' : 'Genap';
        $semesterAkhir = $akhirCetak->month >= 7 ? 'Ganjil' : 'Genap';
    @endphp
    @include('components.kop-surat', [
        'pengaturan' => $lembaga,
        'activeDepartemen' => $departemenSiswa,
        'tampilkanTempatPusatPadaKop' => ($detailRekap ?? false) || !$departemenSiswa,
    ])

    {{-- JUDUL DOKUMEN --}}
    <div class="doc-title">
        <h3>{{ $cetakPortal ? 'Laporan Kehadiran per Pelajaran' : 'Laporan Kehadiran EKBM ' . strtoupper($siswa->nama_lengkap) }}</h3>
        <p>{{ \Carbon\Carbon::parse($dari)->format('d-m-Y') }} s.d {{ \Carbon\Carbon::parse($sampai)->format('d-m-Y') }}</p>
    </div>

    @if($cetakPortal)
        <table class="identitas-cetak" aria-label="Identitas siswa dan periode laporan">
            <tbody>
                <tr>
                    <th id="identitas-nama"><span class="label-identitas">Nama<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-nama">{{ $siswa->nama_lengkap }}</td>
                    <th id="identitas-mapel"><span class="label-identitas">Mapel<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-mapel">{{ $mapelDipilih?->nama_mapel ?? 'Semua mata pelajaran' }}</td>
                </tr>
                <tr>
                    <th id="identitas-nis"><span class="label-identitas">NIS<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-nis">{{ $siswa->nis ?: '—' }}</td>
                    <th id="identitas-semester"><span class="label-identitas">Semester<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-semester">{{ $awalCetak->year === $akhirCetak->year && $semesterAwal === $semesterAkhir ? $semesterAwal : 'Ganjil dan Genap' }}</td>
                </tr>
                <tr>
                    <th id="identitas-kelas"><span class="label-identitas">Kelas<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-kelas">{{ $siswa->kelas?->nama_rombel ?? '—' }}</td>
                    <th id="identitas-bulan"><span class="label-identitas">Bulan<span aria-hidden="true">:</span></span></th>
                    <td headers="identitas-bulan">{{ $awalCetak->isoFormat('MMMM Y') }}@if($awalCetak->format('Y-m') !== $akhirCetak->format('Y-m')) – {{ $akhirCetak->isoFormat('MMMM Y') }}@endif</td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- TABEL PRESENSI EKBM --}}
    <table class="data-table{{ ($detailRekap ?? false) ? ' has-attendance-summary' : '' }}">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                @unless($cetakPortal)
                    <th>Nama Siswa</th>
                    <th style="width: 95px;">NISN</th>
                @endunless
                <th>Mapel</th>
                <th>Guru</th>
                <th style="width: 60px;">Kelas</th>
                <th>Tanggal / Jam</th>
                <th style="width: 80px;">Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataMapel as $idx => $m)
            @php
                $kelasNama = $m->jadwal->kelas->nama_rombel ?? ($siswa->kelas->nama_rombel ?? '-');
                $guruNama = $m->jadwal->guru->nama_lengkap ?? ($m->jadwal->guru->nama ?? '-');
                $mapelNama = $m->jadwal->mataPelajaran->nama_mapel ?? '-';
            @endphp
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                @unless($cetakPortal)
                    <td>{{ $siswa->nama_lengkap }}</td>
                    <td class="center">{{ $siswa->nisn ?? $siswa->nis ?? '-' }}</td>
                @endunless
                <td>{{ $mapelNama }}</td>
                <td>{{ $guruNama }}</td>
                <td class="center">{{ $kelasNama }}</td>
                <td class="center">
                    {{ \Carbon\Carbon::parse($m->tanggal)->format('d/m/Y') }}
                    @if($m->jadwal?->jam_mulai && $m->jadwal?->jam_selesai)
                        <br>{{ substr($m->jadwal->jam_mulai, 0, 5) }} – {{ substr($m->jadwal->jam_selesai, 0, 5) }}
                    @endif
                </td>
                <td class="center font-bold">{{ $cetakPortal && $m->status === 'Alpa' ? 'Tanpa keterangan' : $m->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ $cetakPortal ? 6 : 8 }}" class="center" style="padding: 20px; color: #666; font-style: italic;">
                    Saat ini, data kehadiran E-KBM pada rentang tanggal ini belum ada!
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($dataMapel->count() > 0)
        @php
            $totalHadir = $dataMapel->where('status', 'Hadir')->count();
            $totalIzin  = $dataMapel->where('status', 'Izin')->count();
            $totalSakit = $dataMapel->where('status', 'Sakit')->count();
            $totalAlpa  = $dataMapel->where('status', 'Alpa')->count();
        @endphp
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="{{ $cetakPortal ? 5 : 7 }}" style="text-align: right; padding: 6px 10px;">TOTAL PERTEMUAN:</td>
                <td class="center">{{ $dataMapel->count() }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- KOTAK REKAPITULASI TOTAL KEHADIRAN (HADIR, IZIN, SAKIT, ALPA) --}}
    @if($detailRekap ?? false)
        @php
            $jumlahStatus = $dataMapel->countBy('status');
        @endphp
        <div class="attendance-summary">
            <table aria-label="Total kehadiran">
                <thead>
                    <tr>
                        <th scope="col">Status</th>
                        <th scope="col">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(['Hadir', 'Izin', 'Alpa'] as $status)
                        <tr>
                            <th scope="row">{{ $status }}</th>
                            <td>{{ $jumlahStatus->get($status, 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif($dataMapel->count() > 0)
    <div style="margin-top: -25px; margin-bottom: 25px;">
        <table style="width: auto; border-collapse: collapse; font-size: 11px;">
            <tr>
                <td style="border: 1px solid #444; background: #e5e7eb; font-weight: bold; padding: 5px 12px; text-align: center;">Hadir (H)</td>
                <td style="border: 1px solid #444; background: #e5e7eb; font-weight: bold; padding: 5px 12px; text-align: center;">Izin (I)</td>
                <td style="border: 1px solid #444; background: #e5e7eb; font-weight: bold; padding: 5px 12px; text-align: center;">Sakit (S)</td>
                <td style="border: 1px solid #444; background: #e5e7eb; font-weight: bold; padding: 5px 12px; text-align: center;">Alpa (A)</td>
                <td style="border: 1px solid #444; background: #cbd5e1; font-weight: bold; padding: 5px 12px; text-align: center;">Total</td>
            </tr>
            <tr>
                <td style="border: 1px solid #444; text-align: center; font-weight: bold; padding: 5px 12px;">{{ $totalHadir }}</td>
                <td style="border: 1px solid #444; text-align: center; font-weight: bold; padding: 5px 12px;">{{ $totalIzin }}</td>
                <td style="border: 1px solid #444; text-align: center; font-weight: bold; padding: 5px 12px;">{{ $totalSakit }}</td>
                <td style="border: 1px solid #444; text-align: center; font-weight: bold; padding: 5px 12px;">{{ $totalAlpa }}</td>
                <td style="border: 1px solid #444; text-align: center; font-weight: bold; padding: 5px 12px; background: #f8fafc;">{{ $dataMapel->count() }}</td>
            </tr>
        </table>
    </div>
    @endif

    @include('rekap-mapel.tanda-tangan-siswa', [
        'tampilkanNamaSiswa' => !$cetakPortal,
        'penandatangan' => ($detailRekap ?? false) ? $siswa->kelas?->waliKelas : $departemenSiswa?->kepalaSekolah,
        'jabatanPenandatangan' => ($detailRekap ?? false) ? 'Mengetahui, Wali Kelas' : 'Mengetahui, Kepala Sekolah',
        'tempatTandaTangan' => ($detailRekap ?? false) ? null : $departemenSiswa?->tempat_tanda_tangan,
    ])

</body>
</html>
