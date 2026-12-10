@extends('bendahara.layout')
@section('title', 'Uang Saku')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Uang Saku</h1><p>Kelola saldo siswa dan verifikasi isi saldo dari orang tua.</p></div></header>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.uang-saku'])
@if($unit)
    <form method="GET" action="{{ route('bendahara.uang-saku') }}" class="form-panel spp-kartu filter-panel pilih-instansi">
        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
        <div><label for="nis">Cari siswa dengan NIS</label><input id="nis" name="nis" value="{{ $nis }}" maxlength="100" required></div>
        <button type="submit" class="sekunder">Cari siswa</button>
    </form>

    @if($nis && !$siswa)<p>Siswa dengan NIS tersebut tidak ditemukan di instansi ini.</p>@endif

    @if($siswa)
        <div class="spp-grid">
            <section class="spp-kartu">
                <h2>{{ $siswa->nama_lengkap }}</h2>
                <p>Saldo {{ $unit->nama_departemen }} <strong>Rp{{ number_format($rekening?->saldo ?? 0, 0, ',', '.') }}</strong></p>
                <form method="POST" action="{{ route('bendahara.uang-saku.store') }}" class="form-panel">
                    @csrf
                    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                    <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">
                    <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
                    <label for="jenis">Jenis mutasi</label>
                    <select id="jenis" name="jenis"><option value="masuk" @selected(old('jenis') === 'masuk')>Isi saldo manual</option><option value="keluar" @selected(old('jenis') === 'keluar')>Pengeluaran siswa</option></select>
                    <label for="nominal">Nominal (Rp)</label>
                    <input id="nominal" name="nominal" type="number" min="1" max="1000000000" value="{{ old('nominal') }}" required>
                    <label for="keterangan">Keterangan</label>
                    <input id="keterangan" name="keterangan" maxlength="255" value="{{ old('keterangan') }}" required>
                    <button type="submit">Simpan mutasi</button>
                </form>
            </section>
            <section class="spp-kartu spp-tabel">
                <h2>Riwayat Uang Saku</h2>
                <table>
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Keterangan</th><th>Mutasi</th><th>Saldo</th></tr></thead>
                    <tbody>
                        @forelse($mutasi ?? [] as $item)
                            <tr><td>{{ $mutasi->firstItem() + $loop->index }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td><td>{{ $item->keterangan }}</td>
                                <td>{{ $item->jenis === 'masuk' ? '+' : '−' }}Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($item->saldo_setelah, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($mutasi) @include('bendahara.paginasi', ['halaman' => $mutasi]) @endif
            </section>
        </div>
    @endif

    <section class="spp-kartu spp-tabel">
        <h2>Pengajuan Isi Saldo</h2>
        <table>
            <thead><tr><th scope="col">No.</th><th>Siswa</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($pengajuan as $item)
                    <tr><td>{{ ($pengajuan instanceof \Illuminate\Contracts\Pagination\Paginator ? $pengajuan->firstItem() : 1) + $loop->index }}</td>
                        <td>{{ $item->rekening->siswa?->nama_lengkap ?? 'Siswa sudah dihapus' }}</td>
                        <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td><span class="status-panel status-{{ $item->status }}">{{ \App\Models\UangSakuPengajuan::STATUS[$item->status] }}</span></td>
                        <td><a href="{{ route('bendahara.uang-saku.proses', $item->id) }}">{{ $item->status === 'menunggu' ? 'Proses' : 'Lihat detail' }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pengajuan isi saldo.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('bendahara.paginasi', ['halaman' => $pengajuan])
    </section>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
