@extends('bendahara.layout')
@section('title', 'Tinjau Tagihan')
@section('width', 'ruang-pilihan ruang-keuangan')
@section('content')
<header class="keuangan-kepala"><div><h1>Tinjau Tagihan</h1><p>{{ $unit->nama_departemen }} · Hanya tagihan yang belum terbit dihitung.</p></div></header>
<section class="spp-kartu spp-tabel keuangan-kartu keuangan-pratinjau">
    <table>
        <thead><tr><th>Biaya</th><th>Tagihan baru</th><th>Sudah terbit</th><th>Nominal per siswa</th><th>Batas pembayaran</th><th>Total setelah potongan</th></tr></thead>
        <tbody>
        @foreach($rencana as $item)
            <tr><td>{{ $item['nama'] }}</td><td>{{ $item['siswa']->count() }}</td><td>{{ $item['sudah_terbit'] }}</td>
                <td>Rp{{ number_format($item['nominal'], 0, ',', '.') }}</td>
                <td>{{ $item['kode'] === 'spp' ? \Illuminate\Support\Carbon::parse($item['periode'])->endOfMonth()->format('d/m/Y') : \Illuminate\Support\Carbon::parse($data['jatuh_tempo'])->format('d/m/Y') }}</td>
                <td>Rp{{ number_format($item['total'], 0, ',', '.') }}</td></tr>
        @endforeach
        </tbody>
    </table>
    @php($jumlah = collect($rencana)->sum(fn ($item) => $item['siswa']->count()))
    <div class="aksi-panel">
        <a href="{{ route('bendahara.buku-tagihan', \Illuminate\Support\Arr::only($data, ['departemen_id', 'kelas_id', 'tahun_ajaran_id', 'siswa_id'])) }}">Lihat Daftar Tagihan Siswa</a>
        @if($jumlah)
            <form method="POST" action="{{ route('bendahara.buku-tagihan.terbitkan') }}">
                @csrf
                @foreach(\Illuminate\Support\Arr::except($data, ['biaya']) as $nama => $nilai)
                    <input type="hidden" name="{{ $nama }}" value="{{ $nilai }}">
                @endforeach
                @foreach($data['biaya'] as $kode)<input type="hidden" name="biaya[]" value="{{ $kode }}">@endforeach
                <input type="hidden" name="token" value="{{ $token }}">
                <button type="submit">Buat {{ $jumlah }} Tagihan</button>
            </form>
        @else
            <p>Tidak ada tagihan baru untuk pilihan ini. Kolom <strong>Sudah terbit</strong> menunjukkan tagihan yang sudah dapat dibuka dari daftar siswa.</p>
        @endif
    </div>
</section>
@endsection
