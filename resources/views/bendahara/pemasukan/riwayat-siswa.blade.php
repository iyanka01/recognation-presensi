<div class="spp-tabel">
    <h3>Daftar Tagihan</h3>
    <table>
        <thead><tr><th>No.</th><th>Tagihan</th><th>Jatuh tempo</th><th>Nominal</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($tagihanSiswa as $item)
            <tr><td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_iuran ?? $item->periode->locale('id')->isoFormat('MMMM Y') }}</td>
                <td>{{ $item->jatuh_tempo->format('d/m/Y') }}</td><td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                <td>{{ $item->nominal === 0 ? 'Dibebaskan' : ($item->spp_pembayaran_id ? 'Lunas' : ($item->spp_pengajuan_id ? 'Dalam verifikasi' : 'Belum lunas')) }}</td></tr>
        @empty
            <tr><td colspan="5">Belum ada tagihan untuk jenis pembayaran ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="spp-tabel">
    <h3>Riwayat Kuitansi</h3>
    <table>
        <thead><tr><th>No.</th><th>Kuitansi</th><th>Tanggal</th><th>Metode</th><th>Total transaksi</th></tr></thead>
        <tbody>
        @forelse($riwayat as $item)
            <tr><td>{{ $loop->iteration }}</td><td><a href="{{ route('bendahara.spp.kuitansi', $item->id) }}">{{ $item->nomorCetak() }}</a></td>
                <td>{{ $item->tanggal_bayar->format('d/m/Y') }}</td><td>{{ ucfirst($item->metode) }}</td>
                <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="5">Belum ada kuitansi pembayaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
