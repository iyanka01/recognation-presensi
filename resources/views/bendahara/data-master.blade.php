@extends('bendahara.layout')
@section('title', 'Data Master')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Data Master</h1><p>Referensi siswa, kelas, dan tahun ajaran dari Admin Sekolah.</p></div></header>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.data-master'])
@if($unit)
    <form method="GET" action="{{ route('bendahara.data-master') }}" class="form-panel spp-kartu filter-panel">
        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
        <div>
            <label for="kelas">Kelas</label>
            <select id="kelas" name="kelas_id">
                <option value="">Semua kelas</option>
                @foreach($kelas as $item)
                    <option value="{{ $item->id }}" @selected($kelasId === $item->id)>{{ $item->nama_rombel }}</option>
                @endforeach
            </select>
        </div>
        <div><label for="cari">Nama atau NIS</label><input id="cari" name="cari" value="{{ $cari }}" maxlength="100"></div>
        <button type="submit">Cari siswa</button>
    </form>
    <section class="spp-kartu spp-tabel" aria-label="Daftar siswa">
        <h2>{{ $unit->nama_departemen }} · {{ $siswa->total() }} siswa</h2>
        <table>
            <thead><tr><th scope="col">No.</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Tahun ajaran</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($siswa as $item)
                    <tr><td>{{ ($siswa instanceof \Illuminate\Contracts\Pagination\Paginator ? $siswa->firstItem() : 1) + $loop->index }}</td><td>{{ $item->nama_lengkap }}</td><td>{{ $item->nis }}</td><td>{{ $item->kelas?->nama_rombel ?? '—' }}</td>
                        <td>{{ $item->kelas?->tahunAjaran?->tahun_ajaran ?? '—' }}</td><td>{{ $item->status }}</td></tr>
                @empty
                    <tr><td colspan="6">Tidak ada siswa untuk pilihan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('bendahara.paginasi', ['halaman' => $siswa])
    </section>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
