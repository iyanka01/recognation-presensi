@extends('bendahara.layout')
@section('title', 'Tagihan Lain')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div><h1>Tagihan Lain</h1><p>Terbitkan biaya sekali bayar seperti daftar ulang, seragam, atau kegiatan.</p></div>
    <a class="tombol-panel" href="{{ route('bendahara.spp.verifikasi') }}">Verifikasi Pembayaran</a>
</header>

@if($unit)
    <form method="GET" action="{{ route('bendahara.tagihan-lain') }}" class="form-panel spp-kartu filter-panel pilih-instansi">
        <div>
            <label for="unit">Instansi</label>
            <select id="unit" name="departemen_id">
                @foreach($instansi as $item)
                    <option value="{{ $item->id }}" @selected($unit->is($item))>{{ $item->nama_departemen }}</option>
                @endforeach
            </select>
        </div>
        <button class="sekunder" type="submit">Buka instansi</button>
    </form>

        <section class="spp-kartu" id="terbitkan-iuran">
            <h2>Terbitkan tagihan</h2>
            <p>Pilih siswa atau kelas, tentukan jatuh tempo, lalu periksa pratinjau sebelum menyimpan tagihan.</p>
            @if($jenis->isEmpty())
                <p>Tambahkan jenis tagihan untuk instansi ini terlebih dahulu.</p>
            @else
                <form method="GET" action="{{ route('bendahara.tagihan-lain') }}" class="form-panel">
                    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                    <input type="hidden" name="pratinjau" value="1">
                    <label for="jenis-pilih">Jenis tagihan</label>
                    <select id="jenis-pilih" name="jenis_iuran_id" required>
                        <option value="">Pilih jenis tagihan</option>
                        @foreach($jenis as $item)
                            <option value="{{ $item->id }}" @selected($pilihan?->is($item))>{{ $item->nama }} · {{ $item->nominal === null ? 'Tarif belum diatur' : 'Rp'.number_format($item->nominal, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    <label for="kelas">Kelas</label>
                    <select id="kelas" name="kelas_id">
                        <option value="">Semua kelas</option>
                        @foreach($kelas as $rombel)
                            <option value="{{ $rombel->id }}" @selected(($data['kelas_id'] ?? null) === $rombel->id)>{{ $rombel->nama_rombel }}</option>
                        @endforeach
                    </select>
                    <label for="nis">NIS siswa (kosongkan untuk terbitkan massal)</label>
                    <input id="nis" name="nis" maxlength="100" value="{{ $data['nis'] ?? '' }}">
                    <label for="jatuh-tempo">Jatuh tempo</label>
                    <input id="jatuh-tempo" name="jatuh_tempo" type="date" value="{{ $data['jatuh_tempo'] ?? '' }}" required>
                    <button type="submit" class="sekunder">Lihat pratinjau</button>
                </form>

                @if($pilihan && $pilihan->nominal === null)
                    <p>Tarif {{ $pilihan->nama }} belum diatur. <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}">Buka Pengaturan Pembayaran</a>.</p>
                @elseif($pratinjau !== null)
                    @if($pratinjau > 0 && isset($data['jatuh_tempo']))
                        <p><strong>{{ $pratinjau }} siswa</strong> · Total Rp{{ number_format($pratinjau * $pilihan->nominal, 0, ',', '.') }}</p>
                        <form method="POST" action="{{ route('bendahara.tagihan-lain.terbitkan') }}">
                            @csrf
                            <input type="hidden" name="jenis_iuran_id" value="{{ $pilihan->id }}">
                            <input type="hidden" name="kelas_id" value="{{ $data['kelas_id'] ?? '' }}">
                            <input type="hidden" name="nis" value="{{ $data['nis'] ?? '' }}">
                            <input type="hidden" name="jatuh_tempo" value="{{ $data['jatuh_tempo'] }}">
                            <input type="hidden" name="nominal_pratinjau" value="{{ $pilihan->nominal }}">
                            <input type="hidden" name="jumlah_pratinjau" value="{{ $pratinjau }}">
                            <button type="submit">Terbitkan tagihan</button>
                        </form>
                    @elseif($pratinjau > 0)
                        <p>Isi tanggal jatuh tempo sebelum menerbitkan tagihan.</p>
                    @else
                        <p>Tidak ada siswa aktif yang masih perlu dibuatkan tagihan ini.</p>
                    @endif
                @endif
            @endif
        </section>

    <section class="spp-kartu spp-tabel" aria-label="Daftar tagihan lain">
        <h2>Tagihan terbit @if($pilihan) · {{ $pilihan->nama }} @endif</h2>
        <table>
            <thead><tr><th scope="col">No.</th><th>Siswa</th><th>Tagihan</th><th>Jatuh tempo</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($tagihan as $item)
                    <tr><td>{{ ($tagihan instanceof \Illuminate\Contracts\Pagination\Paginator ? $tagihan->firstItem() : 1) + $loop->index }}</td>
                        <td>{{ $item->nama_siswa }} · {{ $item->kelas }}</td>
                        <td>{{ $item->nama_iuran }}</td>
                        <td>{{ $item->jatuh_tempo->locale('id')->isoFormat('D MMM Y') }}</td>
                        <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->spp_pembayaran_id ? 'Lunas' : ($item->spp_pengajuan_id ? 'Ada pengajuan' : 'Belum bayar') }}</td>
                        <td>
                            @if($item->spp_pembayaran_id)
                                <a href="{{ route('bendahara.spp.kuitansi', $item->spp_pembayaran_id) }}">Kuitansi</a>
                            @elseif($item->spp_pengajuan_id)
                                <a href="{{ route('bendahara.spp.proses', $item->spp_pengajuan_id) }}">Lihat pengajuan</a>
                            @elseif($item->siswa_id)
                                <a href="{{ route('bendahara.spp.bayar', $item->id) }}">Catat bayar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada tagihan untuk pilihan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('bendahara.paginasi', ['halaman' => $tagihan])
    </section>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
