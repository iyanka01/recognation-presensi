@extends('bendahara.layout')
@section('title', 'Dashboard Bendahara')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div>
        <h1>Dashboard Keuangan</h1>
        <p>{{ $awal->locale('id')->isoFormat('MMMM Y') }} · {{ $akun->semua_instansi ? 'Semua Instansi' : 'Instansi Terpilih' }}</p>
    </div>
</header>

<section class="ringkasan-panel" aria-label="Ringkasan SPP">
    <article class="statistik-panel">
        <h2>Penerimaan SPP bulan ini</h2>
        <strong>Rp{{ number_format($ringkasan['penerimaan'], 0, ',', '.') }}</strong>
    </article>
    <article class="statistik-panel">
        <h2>Sisa SPP bulan ini</h2>
        <strong>Rp{{ number_format($ringkasan['sisa'], 0, ',', '.') }}</strong>
    </article>
    <a class="statistik-panel statistik-aksi" href="{{ route('bendahara.spp.verifikasi', ['status' => 'menunggu']) }}">
        <h2>Menunggu verifikasi</h2>
        <strong>{{ $ringkasan['menunggu'] }} <small>pengajuan</small></strong>
        <span>Buka antrean →</span>
    </a>
</section>

@endsection
