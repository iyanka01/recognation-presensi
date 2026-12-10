@extends('bendahara.layout')
@section('title', 'SPP Bulanan')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div><h1>SPP Bulanan</h1><p>Pantau tagihan SPP bulanan dan catat pembayaran.</p></div>
    <div class="aksi-panel">
        @if($unit && $unit->spp_jenis_terdaftar && $tarif)
            <a class="tombol-panel" href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'biaya_awal' => 'spp']) }}">Generate Tagihan SPP</a>
        @endif
        <a href="{{ route('bendahara.keringanan', ['departemen_id' => $unit?->id, 'bulan' => $bulan]) }}">Beasiswa &amp; Potongan</a>
        <a class="tombol-panel" href="{{ route('bendahara.spp.verifikasi') }}">Verifikasi Pembayaran</a>
    </div>
</header>

@if($unit)
    <form class="form-panel spp-kartu filter-panel pilih-instansi" method="GET" action="{{ route('bendahara.spp') }}">
        <div>
        <label for="instansi">Instansi</label>
        <select id="instansi" name="departemen_id">
            @foreach($instansi as $item)
                <option value="{{ $item->id }}" @selected($unit->is($item))>{{ $item->nama_departemen }}</option>
            @endforeach
        </select>
        </div>
        <button type="submit" class="sekunder">Buka instansi</button>
    </form>
    <details class="spp-kartu panel-rekening">
        <summary>Rekening tujuan SPP · {{ $unit->nama_departemen }}</summary>
        <form method="POST" action="{{ route('bendahara.spp.rekening') }}" class="form-panel">
            @csrf @method('PUT')
            <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
            <label for="spp-bank">Nama bank</label>
            <input id="spp-bank" name="spp_bank" value="{{ old('spp_bank', $unit->spp_bank) }}" maxlength="80" required>
            <label for="spp-rekening">Nomor rekening</label>
            <input id="spp-rekening" name="spp_nomor_rekening" inputmode="numeric" value="{{ old('spp_nomor_rekening', $unit->spp_nomor_rekening) }}" maxlength="40" required>
            <label for="spp-pemilik">Nama pemilik rekening</label>
            <input id="spp-pemilik" name="spp_nama_pemilik" value="{{ old('spp_nama_pemilik', $unit->spp_nama_pemilik) }}" maxlength="100" required>
            <button type="submit">Simpan rekening</button>
        </form>
    </details>

    <div class="spp-grid">
        <section class="spp-kartu">
            <h2>Tarif bulanan</h2>
            <p>Tarif yang disimpan berlaku untuk tagihan yang diterbitkan berikutnya.</p>
            <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}#pengaturan-tarif">Buka Pengaturan Pembayaran</a>
        </section>

        <section class="spp-kartu">
            <h2>Tagihan Otomatis</h2>
            @if(!$unit->spp_jenis_terdaftar)
                <p>Daftarkan SPP Bulanan di <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}#pengaturan-tarif">Pengaturan Pembayaran</a>.</p>
            @elseif(!$tarif)
                <p>Simpan tarif bulanan agar tagihan bisa dibuat otomatis.</p>
            @else
                <p>Tagihan bulan berjalan dibuat otomatis untuk siswa aktif sesuai tarif dan periode cicilan. Jatuh tempo mengikuti hari terakhir bulan tersebut.</p>
            @endif
            <form class="form-panel filter-panel" method="GET" action="{{ route('bendahara.spp') }}">
                <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                <div><label for="bulan">Bulan SPP</label><input id="bulan" name="bulan" type="month" value="{{ $bulan }}" required></div>
                <div><label for="kelas">Kelas</label><select id="kelas" name="kelas_id">
                    <option value="">Semua kelas</option>
                    @foreach($kelas as $rombel)
                        <option value="{{ $rombel->id }}" @selected($rombel->id === $kelasId)>{{ $rombel->nama_rombel }}</option>
                    @endforeach
                </select></div>
                <button type="submit" class="sekunder">Tampilkan Tagihan</button>
            </form>
        </section>
    </div>

    <section class="spp-kartu">
        <h2>Tagihan terbit · {{ \Carbon\Carbon::parse($bulan.'-01')->locale('id')->isoFormat('MMMM Y') }}</h2>
        @if($tagihan->isEmpty())
            <p>Belum ada tagihan terbit pada bulan ini.</p>
        @else
            <div class="spp-tabel">
                <table aria-label="Daftar tagihan SPP">
                    <thead><tr><th scope="col">No.</th><th scope="col">Siswa</th><th scope="col">Kelas</th><th scope="col">Jatuh tempo</th><th scope="col">Nominal</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($tagihan as $item)
                            <tr><td>{{ ($tagihan instanceof \Illuminate\Contracts\Pagination\Paginator ? $tagihan->firstItem() : 1) + $loop->index }}</td>
                                <td>{{ $item->nama_siswa }} @if($item->nis)<br><small>NIS {{ $item->nis }}</small>@endif</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->jatuh_tempo->locale('id')->isoFormat('D MMM Y') }}</td>
                                <td>
                                    Rp{{ number_format($item->nominal, 0, ',', '.') }}
                                    @if($item->potongan)<br><small>Potongan Rp{{ number_format($item->potongan, 0, ',', '.') }}</small>@endif
                                </td>
                                <td><span class="status-panel {{ $item->nominal === 0 || $item->spp_pembayaran_id ? 'status-disetujui' : ($item->spp_pengajuan_id ? 'status-menunggu' : '') }}">{{ $item->nominal === 0 ? 'Dibebaskan' : ($item->spp_pembayaran_id ? 'Lunas' : ($item->spp_pengajuan_id ? 'Ada pengajuan' : 'Belum bayar')) }}</span></td>
                                <td>
                                    @if($item->spp_pembayaran_id)
                                        <a href="{{ route('bendahara.spp.kuitansi', $item->spp_pembayaran_id) }}">Kuitansi</a>
                                    @elseif($item->spp_pengajuan_id)
                                        <a href="{{ route('bendahara.spp.proses', $item->spp_pengajuan_id) }}">Lihat pengajuan</a>
                                    @elseif($item->nominal > 0 && $item->siswa_id)
                                        <a href="{{ route('bendahara.spp.bayar', $item->id) }}">Catat bayar</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($tagihan->hasPages())
                <nav class="aksi-panel" aria-label="Halaman tagihan">
                    @if($tagihan->previousPageUrl())<a href="{{ $tagihan->previousPageUrl() }}">Sebelumnya</a>@endif
                    <span>Halaman {{ $tagihan->currentPage() }} dari {{ $tagihan->lastPage() }}</span>
                    @if($tagihan->nextPageUrl())<a href="{{ $tagihan->nextPageUrl() }}">Berikutnya</a>@endif
                </nav>
            @endif
        @endif
    </section>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
