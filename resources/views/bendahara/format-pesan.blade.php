@extends('bendahara.layout')
@section('title', 'Format WhatsApp')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Format WhatsApp</h1><p>Atur isi pesan yang digunakan saat Bendahara memilih kirim notifikasi.</p></div></header>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.format-pesan'])
@if($unit)
    <div class="spp-grid">
        @foreach(['pembayaran' => 'Pembayaran tercatat', 'beasiswa' => 'Keringanan SPP'] as $jenis => $judul)
            <section class="spp-kartu">
                <h2>{{ $judul }}</h2>
                <form method="POST" action="{{ route('bendahara.format-pesan.store') }}" class="form-panel">
                    @csrf
                    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                    <input type="hidden" name="jenis" value="{{ $jenis }}">
                    <label for="format-{{ $jenis }}">Isi pesan</label>
                    <textarea id="format-{{ $jenis }}" name="pesan" rows="5" maxlength="1000" required>{{ old('jenis') === $jenis ? old('pesan') : $format[$jenis] }}</textarea>
                    <small>Isian otomatis <code>{nama_siswa}</code>, <code>{nominal}</code>, <code>{{ $jenis === 'pembayaran' ? '{kuitansi}' : '{periode}' }}</code></small>
                    <button type="submit">Simpan format</button>
                </form>
                <details><summary>Pratinjau format tersimpan</summary>
                    <p>{{ strtr($format[$jenis], ['{nama_siswa}' => 'Nama Siswa', '{nominal}' => 'Rp250.000', '{kuitansi}' => 'SPP-000001', '{periode}' => 'Desember 2026']) }}</p>
                </details>
            </section>
        @endforeach
    </div>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
