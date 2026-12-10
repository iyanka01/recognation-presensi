@extends('bendahara.layout')
@section('title', 'Tagihan Siswa')
@section('width', 'ruang-pilihan ruang-keuangan')
@section('content')
<header class="keuangan-kepala">
    <div><h1>Tagihan Siswa</h1><p>Buat tagihan dari Katalog Biaya dan lihat rincian per siswa.</p></div>
    @if($unit)
        @include('bendahara.dialog-buka', ['dialog' => 'paket-tagihan', 'tautan' => 'generate-tagihan', 'judul' => 'Generate Tagihan Siswa', 'kelasPemicu' => 'keuangan-tombol-utama', 'ikonPemicu' => 'plus', 'kolom' => 'biaya', 'langsung' => filled($filter['biaya_awal'] ?? null)])
            @include('bendahara.buku-tagihan.form')
        </dialog>
    @endif
</header>

@if($unit)
    <form class="form-panel spp-kartu filter-panel keuangan-filter" method="GET" action="{{ route('bendahara.buku-tagihan') }}">
        <div><label for="buku-instansi">Instansi</label>
            <select id="buku-instansi" name="departemen_id" onchange="this.form.elements.kelas_id.value=''; this.form.elements.tahun_ajaran_id.value='';">
                @foreach($instansi as $item)
                    <option value="{{ $item->id }}" @selected($unit->is($item))>{{ $item->nama_departemen }}</option>
                @endforeach
            </select>
        </div>
        <div><label for="buku-kelas">Kelas</label><select id="buku-kelas" name="kelas_id">
            <option value="">Semua kelas</option>
            @foreach($kelas as $item)<option value="{{ $item->id }}" @selected(($filter['kelas_id'] ?? null) === $item->id)>{{ $item->nama_rombel }}</option>@endforeach
        </select></div>
        <div><label for="buku-tahun">Tahun ajaran</label><select id="buku-tahun" name="tahun_ajaran_id">
            <option value="">Semua tahun</option>
            @foreach($tahun as $item)<option value="{{ $item->id }}" @selected(($filter['tahun_ajaran_id'] ?? null) === $item->id)>{{ $item->tahun_ajaran }}</option>@endforeach
        </select></div>
        <div><label for="buku-cari">Cari siswa</label><input id="buku-cari" name="cari" placeholder="Nama atau NIS" value="{{ $filter['cari'] ?? '' }}" maxlength="120"></div>
        <button type="submit" class="sekunder">Tampilkan</button>
    </form>
    <section class="spp-kartu spp-tabel keuangan-kartu">
        <div class="keuangan-judul-tabel"><h2>Buku Tagihan Siswa</h2><p>{{ $daftar->total() }} siswa dalam hasil filter</p></div>
        <table>
            <thead><tr><th>No.</th><th>Siswa</th><th>Kelas</th><th>Tahun Ajaran</th><th>Sisa Tagihan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($daftar as $item)
                <tr>
                    <td>{{ $daftar->firstItem() + $loop->index }}</td><td><strong>{{ $item->nama_lengkap }}</strong><br><small>NIS {{ $item->nis }}</small></td>
                    <td>{{ $item->kelas?->nama_rombel }}</td><td>{{ $item->kelas?->tahunAjaran?->tahun_ajaran ?? '—' }}</td>
                    <td class="keuangan-angka">Rp{{ number_format($item->sisa_tagihan, 0, ',', '.') }}</td>
                    <td><a class="keuangan-detail" href="{{ route('bendahara.buku-tagihan', array_replace($filter, ['departemen_id' => $unit->id, 'siswa_id' => $item->id, 'page' => $daftar->currentPage(), 'biaya_awal' => null])) }}" aria-label="Lihat tagihan {{ $item->nama_lengkap }}">Lihat Tagihan</a></td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="keuangan-kosong">Tidak ada siswa yang sesuai dengan filter.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        @include('bendahara.paginasi', ['halaman' => $daftar])
    </section>
    @if($siswa)
        <button type="button" data-dialog-buka="detail-buku" hidden aria-hidden="true">Detail siswa</button>
        @include('bendahara.dialog-buka', ['dialog' => 'detail-buku', 'judul' => 'Tagihan Siswa', 'kolom' => 'biaya', 'langsung' => !$errors->any() && empty($filter['biaya_awal']), 'tanpaPemicu' => true])
            @include('bendahara.buku-tagihan.detail')
        </dialog>
    @endif
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
