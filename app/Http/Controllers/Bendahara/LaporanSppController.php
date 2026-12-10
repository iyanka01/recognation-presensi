<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\SppPembayaran;
use App\Models\SppTagihan;
use App\Models\KeuanganPengeluaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanSppController extends Controller
{
    public function riwayat(Request $request)
    {
        [$filter, $instansi] = $this->filterPembayaran($request);
        $transaksi = $this->queryPembayaran($filter, $instansi)
            ->with(['departemen', 'tagihans'])->orderByDesc('tanggal_bayar')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('bendahara.laporan.riwayat', compact('filter', 'instansi', 'transaksi'));
    }

    public function tagihan(Request $request, string $kelompok)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'nama' => ['nullable', 'string', 'max:120'],
            'kelas' => ['nullable', 'string', 'max:120'],
            'dari' => ['nullable', 'date_format:Y-m'],
            'sampai' => ['nullable', 'date_format:Y-m', 'after_or_equal:dari'],
        ]);
        $instansi = $this->instansi($request, $filter);
        $judul = $kelompok === 'per-siswa' ? 'Laporan Per Siswa' : 'Laporan Per Kelas';
        $query = SppTagihan::whereIn('departemen_id', $this->cakupan($filter, $instansi))
            ->when($filter['dari'] ?? null, fn (Builder $query, $bulan) => $query->where('periode', '>=', $bulan.'-01'))
            ->when($filter['sampai'] ?? null, fn (Builder $query, $bulan) => $query->where('periode', '<=', $bulan.'-01'))
            ->when($filter['kelas'] ?? null, fn (Builder $query, $kelas) => $query->where('kelas', $kelas))
            ->when($filter['nama'] ?? null, fn (Builder $query, $nama) => $query->where(fn (Builder $siswa) =>
                $siswa->where('nama_siswa', 'like', '%'.$nama.'%')->orWhere('nis', $nama)));

        $kolom = $kelompok === 'per-siswa' ? ['nama_siswa', 'nis'] : [];
        $kolom = array_merge(['departemen_id', 'kelas'], $kolom);
        $daftar = $query->with('departemen')->select($kolom)
            ->selectRaw('SUM(nominal) AS total, SUM(CASE WHEN spp_pembayaran_id IS NOT NULL THEN nominal ELSE 0 END) AS dibayar')
            ->groupBy($kolom)->orderBy('kelas')->orderBy('departemen_id');
        foreach (array_slice($kolom, 2) as $namaKolom) {
            $daftar->orderBy($namaKolom);
        }
        $daftar = $daftar->paginate(20)->withQueryString();

        return view('bendahara.laporan.tagihan', compact('judul', 'kelompok', 'filter', 'instansi', 'daftar'));
    }

    public function tunggakan(Request $request)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'status' => ['nullable', 'in:tunggakan,belum-lunas'],
        ]);
        $instansi = $this->instansi($request, $filter);
        $cakupan = $this->cakupan($filter, $instansi);
        $status = $filter['status'] ?? 'tunggakan';
        $belumTerdaftar = \App\Models\SppTarif::whereIn('departemen_id', $cakupan)
            ->whereIn('departemen_id', $instansi->filter(fn ($unit) => !$unit->spp_jenis_terdaftar)->modelKeys())
            ->pluck('departemen_id')->map(fn ($id) => $instansi->find($id));
        $query = SppTagihan::whereIn('departemen_id', $cakupan)
            ->whereNull('spp_pembayaran_id')->where('nominal', '>', 0)
            ->when($status === 'tunggakan', fn (Builder $query) => $query->whereDate('jatuh_tempo', '<', today()->toDateString()))
            ->when($filter['bulan'] ?? null, fn (Builder $query, $bulan) => $query->whereDate('periode', $bulan.'-01'));

        $total = (clone $query)->sum('nominal');
        $tagihan = $query->with('departemen')->orderBy('jatuh_tempo')->orderBy('id')->paginate(20)->withQueryString();

        return view('bendahara.laporan.tunggakan', compact('filter', 'instansi', 'total', 'tagihan', 'status', 'belumTerdaftar'));
    }

    public function penerimaan(Request $request)
    {
        [$filter, $instansi] = $this->filterPembayaran($request);
        $ringkasan = $this->ringkasanPenerimaan($filter, $instansi);
        $pengeluaran = $this->ringkasanPengeluaran($filter, $instansi);
        $cetak = $request->boolean('cetak');

        return view('bendahara.laporan.penerimaan', compact('filter', 'instansi', 'ringkasan', 'pengeluaran', 'cetak'));
    }

    public function excel(Request $request)
    {
        [$filter, $instansi] = $this->filterPembayaran($request);
        $ringkasan = $this->ringkasanPenerimaan($filter, $instansi);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Penerimaan Iuran');
        $sheet->setCellValue('A1', 'Laporan Penerimaan Iuran');
        $sheet->setCellValue('A2', $filter['dari'].' s.d. '.$filter['sampai']);
        $sheet->fromArray(['Instansi', 'Metode', 'Transaksi', 'Penerimaan (Rp)'], null, 'A4');
        foreach ($ringkasan as $index => $item) {
            $baris = $index + 5;
            $sheet->setCellValueExplicit('A'.$baris, $item->departemen->nama_departemen, DataType::TYPE_STRING);
            $sheet->fromArray([ucfirst($item->metode), (int) $item->jumlah, (int) $item->penerimaan], null, 'B'.$baris);
        }
        $akhir = $ringkasan->count() + 5;
        $sheet->fromArray(['Total', null, (int) $ringkasan->sum('jumlah'), (int) $ringkasan->sum('penerimaan')], null, 'A'.$akhir);
        $sheet->getStyle('A4:D4')->getFont()->setBold(true);
        $sheet->getStyle('A'.$akhir.':D'.$akhir)->getFont()->setBold(true);
        $sheet->getStyle('D5:D'.$akhir)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getColumnDimension('A')->setWidth(34);
        $sheet->getColumnDimension('D')->setWidth(23);
        $keluar = $spreadsheet->createSheet();
        $keluar->setTitle('Pengeluaran');
        $keluar->setCellValue('A1', 'Laporan Pengeluaran');
        $keluar->setCellValue('A2', $filter['dari'].' s.d. '.$filter['sampai']);
        $keluar->fromArray(['Instansi', 'Sumber', 'Jumlah transaksi', 'Pengeluaran (Rp)'], null, 'A4');
        $pengeluaran = $this->ringkasanPengeluaran($filter, $instansi);
        foreach ($pengeluaran as $index => $item) {
            $baris = $index + 5;
            $keluar->setCellValueExplicit('A'.$baris, $item->departemen->nama_departemen, DataType::TYPE_STRING);
            $keluar->fromArray([ucfirst($item->sumber), (int) $item->jumlah, (int) $item->pengeluaran], null, 'B'.$baris);
        }
        $akhirKeluar = $pengeluaran->count() + 5;
        $keluar->fromArray(['Total', null, (int) $pengeluaran->sum('jumlah'), (int) $pengeluaran->sum('pengeluaran')], null, 'A'.$akhirKeluar);
        $keluar->getStyle('A4:D4')->getFont()->setBold(true);
        $keluar->getStyle('A'.$akhirKeluar.':D'.$akhirKeluar)->getFont()->setBold(true);
        $keluar->getStyle('D5:D'.$akhirKeluar)->getNumberFormat()->setFormatCode('#,##0');
        $keluar->getColumnDimension('A')->setWidth(34);
        $keluar->getColumnDimension('C')->setWidth(20);
        $keluar->getColumnDimension('D')->setWidth(23);

        return response()->streamDownload(fn () => (new Xlsx($spreadsheet))->save('php://output'),
            'penerimaan-iuran-'.$filter['dari'].'-'.$filter['sampai'].'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Cache-Control' => 'private, no-store']);
    }

    private function filterPembayaran(Request $request): array
    {
        $filter = $request->merge([
            'dari' => $request->query('dari') ?? today()->startOfMonth()->toDateString(),
            'sampai' => $request->query('sampai') ?? today()->toDateString(),
        ])->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'metode' => ['nullable', 'in:tunai,transfer'],
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        return [$filter, $this->instansi($request, $filter)];
    }

    private function instansi(Request $request, array $filter): Collection
    {
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        abort_if(isset($filter['departemen_id']) && !$instansi->find($filter['departemen_id']), 404);

        return $instansi;
    }

    private function cakupan(array $filter, Collection $instansi): array
    {
        return isset($filter['departemen_id']) ? [$filter['departemen_id']] : $instansi->modelKeys();
    }

    private function queryPembayaran(array $filter, Collection $instansi): Builder
    {
        return SppPembayaran::whereIn('departemen_id', $this->cakupan($filter, $instansi))
            ->whereDate('tanggal_bayar', '>=', $filter['dari'])
            ->whereDate('tanggal_bayar', '<=', $filter['sampai'])
            ->when($filter['metode'] ?? null, fn (Builder $query, $metode) => $query->where('metode', $metode));
    }

    private function ringkasanPenerimaan(array $filter, Collection $instansi): Collection
    {
        return $this->queryPembayaran($filter, $instansi)->with('departemen')
            ->selectRaw('departemen_id, metode, COUNT(*) AS jumlah, SUM(total) AS penerimaan')
            ->groupBy('departemen_id', 'metode')->get()
            ->sortBy([fn ($a, $b) => strcasecmp($a->departemen->nama_departemen, $b->departemen->nama_departemen), ['metode', 'asc']])
            ->values();
    }

    private function ringkasanPengeluaran(array $filter, Collection $instansi): Collection
    {
        return KeuanganPengeluaran::whereIn('departemen_id', $this->cakupan($filter, $instansi))
            ->whereDate('tanggal', '>=', $filter['dari'])->whereDate('tanggal', '<=', $filter['sampai'])
            ->when($filter['metode'] ?? null, fn (Builder $query, $sumber) => $query->where('sumber', $sumber))
            ->with('departemen')->selectRaw('departemen_id, sumber, COUNT(*) AS jumlah, SUM(nominal) AS pengeluaran')
            ->groupBy('departemen_id', 'sumber')->orderBy('departemen_id')->orderBy('sumber')->get();
    }
}
