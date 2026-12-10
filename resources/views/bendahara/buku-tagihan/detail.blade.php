<div class="buku-identitas-aksi">
    <p><strong>{{ $siswa->nama_lengkap }}</strong><br>NIS {{ $siswa->nis }} · {{ $siswa->kelas?->nama_rombel }}</p>
    <button type="button" data-dialog-tutup data-dialog-lanjut="paket-tagihan">Generate Tagihan Siswa Ini</button>
</div>

<h3>Iuran Sekali Bayar</h3>
<div class="spp-tabel">
    <table>
        <thead><tr><th>Nama Iuran</th><th>Nominal</th><th>Terbayar</th><th>Status</th></tr></thead>
        <tbody>
            @php
                $iuranTerbit = $tagihan->whereNotNull('jenis_iuran_id');
                $iuranBelumTerbit = $katalog->whereNotIn('id', $iuranTerbit->pluck('jenis_iuran_id')->all());
            @endphp
            @foreach($iuranTerbit as $item)
                <tr>
                    <td>{{ $item->nama_iuran }}</td>
                    <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->spp_pembayaran_id ? $item->nominal : 0, 0, ',', '.') }}</td>
                    <td>{{ $item->spp_pembayaran_id ? 'Lunas' : ($item->spp_pengajuan_id ? 'Dalam Verifikasi' : 'Belum Lunas') }}</td>
                </tr>
            @endforeach
            @foreach($iuranBelumTerbit as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td><td>—</td>
                    <td>Belum Terbit · <a href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'siswa_id' => $siswa->id, 'biaya_awal' => $item->id]) }}">Buat Tagihan</a></td>
                </tr>
            @endforeach
            @if($iuranTerbit->isEmpty() && $iuranBelumTerbit->isEmpty())
                <tr><td colspan="4">Belum ada iuran sekali bayar di Katalog Biaya.</td></tr>
            @endif
        </tbody>
    </table>
</div>

@if($bulanSpp->isNotEmpty())
    <h3>SPP Bulanan <small>· {{ $bulanSpp->first()['bulan']->locale('id')->isoFormat('MMM YYYY') }} – {{ $bulanSpp->last()['bulan']->locale('id')->isoFormat('MMM YYYY') }}</small></h3>
    <div class="buku-bulan">
        @foreach($bulanSpp as $baris)
            @php
                $item = $baris['tagihan'];
                [$status, $tampilan] = match (true) {
                    !$item => ['Belum Terbit', 'belum-terbit'],
                    $item->nominal === 0 => ['Dibebaskan', 'selesai'],
                    (bool) $item->spp_pembayaran_id => ['Lunas', 'selesai'],
                    (bool) $item->spp_pengajuan_id => ['Dalam Verifikasi', 'verifikasi'],
                    default => ['Belum Lunas', 'belum-lunas'],
                };
            @endphp
            <article class="buku-bulan-{{ $tampilan }}">
                <strong>{{ $baris['bulan']->locale('id')->isoFormat('MMMM') }}</strong>
                <small>{{ $status }}</small>
                @if($item)
                    <span>Sisa Rp{{ number_format($item->spp_pembayaran_id ? 0 : $item->nominal, 0, ',', '.') }}</span>
                @endif
            </article>
        @endforeach
    </div>
@endif
<div class="aksi-panel buku-detail-aksi">
    <a href="{{ route('bendahara.pemasukan', ['departemen_id' => $unit->id, 'siswa_id' => $siswa->id]) }}">Buka Penerimaan</a>
</div>
