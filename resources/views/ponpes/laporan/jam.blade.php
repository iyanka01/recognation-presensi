@extends('ponpes.layouts.app')
@section('title', 'Rekap Jam Mengajar')
@section('content')
    <header class="school-heading school-heading-actions">
        <div><h1>Rekap Jam Mengajar Ustadz dan Ustadzah</h1><p>Bandingkan jadwal dengan sesi dan waktu mengajar yang tercatat di jurnal.</p></div>
        <a class="button school-primary" href="{{ route('ponpes.rekap-jam', request()->only('dari', 'sampai', 'bulan', 'kelas', 'pengajar') + ['cetak' => 1]) }}" target="_blank" rel="noopener">Cetak Rekap (PDF)</a>
    </header>
    <div class="roster-overview school-summary">
        <div class="card"><span>Total Jam Mengajar</span><strong>{{ collect($rekap)->sum('jumlah_jam') }} <small>JP</small></strong></div>
        <div class="card"><span>Total Tatap Muka / Sesi</span><strong>{{ collect($rekap)->sum('sesi') }}</strong></div>
        <div class="card"><span>Pengajar Terdata</span><strong>{{ count($rekap) }}</strong></div>
    </div>
    @include('ponpes.laporan.filter')
    @include('ponpes.laporan.rekap')
@endsection
