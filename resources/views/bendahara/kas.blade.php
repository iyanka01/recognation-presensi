@extends('bendahara.layout')
@section('title', 'Kas & Rekening')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div><h1>Kas &amp; Rekening</h1><p>Saldo pembukuan dari penerimaan dan pengeluaran yang tercatat.</p></div>
    @if($unit)<a class="tombol-panel" href="{{ route('bendahara.pengeluaran', ['departemen_id' => $unit->id]) }}">Catat pengeluaran</a>@endif
</header>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.kas'])
@if($unit)
    <div class="spp-grid">
        @foreach($ringkasan as $sumber => $data)
            <section class="spp-kartu">
                <h2>{{ $data['label'] }}</h2>
                @if($sumber === 'transfer')
                    @if($unit->spp_nomor_rekening)
                        <p>{{ $unit->spp_bank }} · {{ $unit->spp_nomor_rekening }}<br>{{ $unit->spp_nama_pemilik }}</p>
                    @endif
                    <a href="{{ route('bendahara.spp', ['departemen_id' => $unit->id]) }}">Pengaturan rekening tujuan</a>
                @endif
                <dl class="kuitansi-identitas">
                    <dt>Saldo awal</dt><dd>Rp{{ number_format($data['awal'], 0, ',', '.') }}</dd>
                    <dt>Penerimaan iuran</dt><dd>Rp{{ number_format($data['masuk'], 0, ',', '.') }}</dd>
                    <dt>Pengeluaran</dt><dd>Rp{{ number_format($data['keluar'], 0, ',', '.') }}</dd>
                    <dt>Saldo tercatat</dt><dd><strong>Rp{{ number_format($data['saldo'], 0, ',', '.') }}</strong></dd>
                </dl>
                @unless($data['ditetapkan'])
                    <form method="POST" action="{{ route('bendahara.kas.saldo-awal') }}" class="form-panel">
                        @csrf
                        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                        <input type="hidden" name="sumber" value="{{ $sumber }}">
                        <label for="saldo-{{ $sumber }}">Saldo sebelum penerimaan tercatat (Rp)</label>
                        <input id="saldo-{{ $sumber }}" name="nominal" type="number" min="0" max="1000000000000" value="0" required>
                        <button type="submit">Tetapkan saldo awal</button>
                    </form>
                @endunless
            </section>
        @endforeach
    </div>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
