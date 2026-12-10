<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\JenisIuran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SppTagihan;
use App\Models\SppTarif;
use App\Models\TahunAjaran;
use App\Services\Keuangan\TerbitkanTagihanSpp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BukuTagihanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'], 'kelas_id' => ['nullable', 'uuid'],
            'siswa_id' => ['nullable', 'uuid'], 'cari' => ['nullable', 'string', 'max:120'],
            'tahun_ajaran_id' => ['nullable', 'uuid'], 'biaya_awal' => ['nullable', 'string', 'max:24'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);
        $kelas = Kelas::with('tahunAjaran')->where('departemen_id', $unit?->id)->orderBy('nama_rombel')->get();
        $tahun = $kelas->pluck('tahunAjaran')->filter()->unique('id');
        $cari = $filter['cari'] ?? null;
        $daftar = $this->siswa($unit?->id, $filter)->with('kelas.tahunAjaran')
            ->addSelect(['sisa_tagihan' => SppTagihan::query()->selectRaw('COALESCE(SUM(nominal), 0)')
                ->whereColumn('siswa_id', 'siswa.id')->where('departemen_id', $unit?->id)
                ->whereNull('spp_pembayaran_id')])
            ->when(filled($cari), fn ($query) => $query->where(fn ($siswa) =>
                $siswa->where('nis', $cari)->orWhere('nama_lengkap', 'like', '%'.$cari.'%')))
            ->orderBy('nama_lengkap')->orderBy('id')->paginate(20)->withQueryString();
        $siswa = isset($filter['siswa_id']) ? $this->siswa($unit?->id, [])->with('kelas.tahunAjaran')->findOrFail($filter['siswa_id']) : null;
        $tagihan = $siswa ? SppTagihan::where('departemen_id', $unit->id)->where('siswa_id', $siswa->id)->orderBy('periode')->get() : collect();
        $tarif = $unit?->spp_jenis_terdaftar ? SppTarif::find($unit->id) : null;
        $tahunAjaran = isset($filter['tahun_ajaran_id']) ? $tahun->firstWhere('id', $filter['tahun_ajaran_id']) : ($tarif?->mulai_tagihan ? null : $siswa?->kelas?->tahunAjaran);
        [$awal, $akhir] = $this->rentangSpp($tarif, $tahunAjaran);
        $bulanSpp = collect();
        if ($siswa && ($tarif || $tagihan->contains(fn ($item) => $item->jenis_iuran_id === null))) {
            $sudahTerbit = $tagihan->whereNull('jenis_iuran_id')->keyBy(fn ($item) => $item->periode->format('Y-m'));
            for ($bulan = $awal->copy(); $bulan->lte($akhir); $bulan->addMonth()) {
                $bulanSpp->push(['bulan' => $bulan->copy(), 'tagihan' => $sudahTerbit->get($bulan->format('Y-m'))]);
            }
        }
        $katalog = JenisIuran::where('departemen_id', $unit?->id)->whereNotNull('nominal')->orderBy('nama')->get();

        return view('bendahara.buku-tagihan.index', compact('filter', 'instansi', 'unit', 'kelas', 'tahun', 'daftar', 'siswa', 'tagihan', 'bulanSpp', 'tarif', 'katalog'));
    }

    public function pratinjau(Request $request, TerbitkanTagihanSpp $penerbit)
    {
        [$unit, $data] = $this->masukan($request);
        $rencana = $this->rencana($unit, $data, $penerbit);
        $token = $this->token($unit, $data, $rencana);

        return view('bendahara.buku-tagihan.pratinjau', compact('unit', 'data', 'rencana', 'token'));
    }

    public function terbitkan(Request $request, TerbitkanTagihanSpp $penerbit)
    {
        [$unit, $data] = $this->masukan($request);
        $token = $request->validate(['token' => ['required', 'string', 'size:64']])['token'];
        $akun = $request->user('bendahara');
        $jumlah = DB::transaction(function () use ($unit, $data, $penerbit, $token, $akun) {
            $unit = Departemen::lockForUpdate()->findOrFail($unit->id);
            $rencana = $this->rencana($unit, $data, $penerbit, true);
            if (!hash_equals($this->token($unit, $data, $rencana), $token)) {
                throw ValidationException::withMessages(['biaya' => 'Tarif atau sasaran berubah. Buka kembali pratinjau tagihan.']);
            }
            $jumlah = 0;
            foreach ($rencana as $baris) {
                if ($baris['kode'] === 'spp') {
                    $periode = Carbon::parse($baris['periode']);
                    $jumlah += $penerbit->terbitkan($unit->id, $periode->toDateString(), $periode->copy()->endOfMonth()->toDateString(),
                        $data['kelas_id'] ?? null, $akun->id, null, $baris['siswa']->modelKeys());

                    continue;
                }

                foreach ($baris['siswa'] as $anak) {
                    SppTagihan::create([
                        'siswa_id' => $anak->id, 'departemen_id' => $unit->id, 'bendahara_account_id' => $akun->id,
                        'jenis_iuran_id' => (int) $baris['kode'], 'nama_iuran' => $baris['nama'],
                        'nama_siswa' => $anak->nama_lengkap, 'nis' => $anak->nis, 'kelas' => $anak->kelas->nama_rombel,
                        'periode' => substr($data['jatuh_tempo'], 0, 7).'-01', 'jatuh_tempo' => $data['jatuh_tempo'],
                        'nominal' => $baris['nominal'],
                    ]);
                    $jumlah++;
                }
            }

            return $jumlah;
        }, 3);

        return redirect()->route('bendahara.buku-tagihan', ['departemen_id' => $unit->id] + array_intersect_key($data, array_flip(['kelas_id', 'tahun_ajaran_id', 'siswa_id'])))
            ->with('success', $jumlah ? $jumlah.' tagihan berhasil dibuat.' : 'Semua tagihan pada pilihan ini sudah ada.');
    }

    private function masukan(Request $request): array
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'], 'kelas_id' => ['nullable', 'uuid'], 'tahun_ajaran_id' => ['nullable', 'uuid'],
            'siswa_id' => ['nullable', 'uuid'], 'biaya' => ['required', 'array', 'min:1', 'max:100'],
            'biaya.*' => ['required', 'string', 'max:24', 'distinct'],
            'jatuh_tempo' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        if (collect($data['biaya'])->contains(fn ($kode) => $kode !== 'spp') && empty($data['jatuh_tempo'])) {
            throw ValidationException::withMessages(['jatuh_tempo' => 'Isi batas pembayaran untuk iuran sekali bayar.']);
        }
        if (!empty($data['kelas_id'])) {
            abort_unless(Kelas::where('departemen_id', $unit->id)->whereKey($data['kelas_id'])->exists(), 404);
        }
        if (!empty($data['siswa_id'])) {
            abort_unless($this->siswa($unit->id, $data)->whereKey($data['siswa_id'])->exists(), 404);
        }

        return [$unit, $data];
    }

    private function siswa(?string $unit, array $data): Builder
    {
        return Siswa::query()->whereHas('kelas', fn ($kelas) => $kelas->where('departemen_id', $unit)
            ->when($data['tahun_ajaran_id'] ?? null, fn ($q, $id) => $q->where('tahun_ajaran_id', $id)))
            ->when($data['kelas_id'] ?? null, fn ($q, $id) => $q->where('kelas_id', $id));
    }

    private function rencana(Departemen $unit, array $data, TerbitkanTagihanSpp $penerbit, bool $kunci = false): array
    {
        $query = $this->siswa($unit->id, $data)->where('status', 'Aktif')->with('kelas')
            ->when($data['siswa_id'] ?? null, fn ($q, $id) => $q->whereKey($id))->orderBy('id');
        $siswa = ($kunci ? $query->lockForUpdate() : $query)->get();
        $rencana = [];
        foreach ($data['biaya'] as $kode) {
            if ($kode === 'spp') {
                $tarif = $unit->spp_jenis_terdaftar ? SppTarif::find($unit->id) : null;
                if (!$tarif) {
                    throw ValidationException::withMessages(['biaya' => 'Atur tarif SPP di Katalog Biaya terlebih dahulu.']);
                }
                $tahun = !empty($data['tahun_ajaran_id']) ? TahunAjaran::findOrFail($data['tahun_ajaran_id']) : null;
                if (!$tahun && !$tarif->mulai_tagihan && !empty($data['kelas_id'])) {
                    $tahun = Kelas::find($data['kelas_id'])?->tahunAjaran;
                }
                [$awal, $akhir] = $this->rentangSpp($tarif, $tahun);
                if ($awal->gt($akhir)) {
                    throw ValidationException::withMessages(['biaya' => 'Periode SPP tidak beririsan dengan tahun ajaran yang dipilih.']);
                }
                for ($bulan = $awal->copy(); $bulan->lte($akhir); $bulan->addMonth()) {
                    $periode = $bulan->toDateString();
                    $calon = $penerbit->calonTagihan($unit->id, $data['kelas_id'] ?? null, $periode)
                        ->whereIn('id', $siswa->modelKeys())->orderBy('id');
                    $id = ($kunci ? $calon->lockForUpdate() : $calon)->pluck('id');
                    $target = $siswa->whereIn('id', $id)->values();
                    $potongan = $penerbit->potongan($unit->id, $periode, $id, $tarif->nominal)->sum();
                    $rencana[] = ['kode' => $kode, 'nama' => 'SPP '.$bulan->locale('id')->isoFormat('MMMM Y'), 'periode' => $periode,
                        'nominal' => $tarif->nominal, 'siswa' => $target, 'sudah_terbit' => $siswa->count() - $target->count(),
                        'total' => $target->count() * $tarif->nominal - $potongan];
                }

                continue;
            }

            abort_unless(ctype_digit($kode), 404);
            $jenis = JenisIuran::where('departemen_id', $unit->id)->whereNotNull('nominal')->findOrFail((int) $kode);
            $terbit = SppTagihan::where('jenis_iuran_id', $jenis->id)->whereIn('siswa_id', $siswa->modelKeys())->pluck('siswa_id');
            $target = $siswa->whereNotIn('id', $terbit)->values();
            $rencana[] = ['kode' => (string) $jenis->id, 'nama' => $jenis->nama, 'nominal' => $jenis->nominal, 'siswa' => $target,
                'sudah_terbit' => $siswa->count() - $target->count(), 'total' => $target->count() * $jenis->nominal];
        }

        return $rencana;
    }

    private function rentangSpp(?SppTarif $tarif, ?TahunAjaran $tahun): array
    {
        $sekarang = today();
        $awalTahun = $sekarang->copy()->startOfYear()->addMonths(6)->subYears($sekarang->month < 7 ? 1 : 0);
        $awal = $tahun?->tanggal_mulai?->copy()->startOfMonth() ?? $awalTahun;
        $akhir = $tahun?->tanggal_akhir?->copy()->startOfMonth() ?? $awal->copy()->addMonths(11);
        if (!$tarif?->mulai_tagihan) {
            return [$awal, $akhir];
        }

        $mulaiTarif = $tarif->mulai_tagihan->copy();
        $akhirTarif = $mulaiTarif->copy()->addMonths($tarif->jumlah_cicilan - 1);
        if (!$tahun) {
            return [$mulaiTarif, $akhirTarif];
        }

        return [$awal->max($mulaiTarif), $akhir->min($akhirTarif)];
    }

    private function token(Departemen $unit, array $data, array $rencana): string
    {
        $ringkasan = array_map(fn ($item) => [$item['kode'], $item['nama'], $item['periode'] ?? null, $item['nominal'], $item['total'], $item['siswa']->modelKeys()], $rencana);

        return hash_hmac('sha256', json_encode([$unit->id, $data['jatuh_tempo'] ?? null, today()->format('Y-m'), $ringkasan], JSON_THROW_ON_ERROR), config('app.key'));
    }
}
