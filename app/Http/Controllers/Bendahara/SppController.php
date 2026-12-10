<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Kelas;
use App\Models\JenisIuran;
use App\Models\SppTagihan;
use App\Models\SppTarif;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\Keuangan\TerbitkanTagihanSpp;
use App\Services\Keuangan\ReferensiPembayaran;
use Illuminate\Validation\ValidationException;

class SppController extends Controller
{
    public function besarPembayaran(Request $request, ReferensiPembayaran $referensiPembayaran)
    {
        $filter = $request->validate(['departemen_id' => ['nullable', 'uuid']]);
        $instansi = $this->instansi($request)->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);
        $tarif = $unit ? SppTarif::find($unit->id) : null;
        $jenis = $unit ? JenisIuran::where('departemen_id', $unit->id)->orderBy('nama')->get() : collect();
        $tahunBuku = $unit ? DB::table('keuangan_referensis')->where('departemen_id', $unit->id)->where('jenis', 'tahun-buku')
            ->where('mulai', '<=', today()->toDateString())->where('selesai', '>=', today()->toDateString())->value('nama') : null;

        $referensi = $referensiPembayaran->daftar($unit?->id);

        return view('bendahara.besar-pembayaran', compact('unit', 'instansi', 'tarif', 'jenis', 'tahunBuku', 'referensi'));
    }

    public function index(Request $request, TerbitkanTagihanSpp $penerbit)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'kelas_id' => ['nullable', 'uuid'],
            'jatuh_tempo' => ['nullable', 'date_format:Y-m-d'],
            'pratinjau' => ['nullable', 'boolean'],
        ]);

        $instansi = $this->instansi($request)->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);

        $bulan = $filter['bulan'] ?? today()->format('Y-m');
        $periode = $bulan.'-01';
        $jatuhTempo = $filter['jatuh_tempo'] ?? Carbon::parse($periode)->endOfMonth()->toDateString();
        $kelas = $unit ? Kelas::where('departemen_id', $unit->id)->orderBy('nama_rombel')->get() : collect();
        $kelasId = $filter['kelas_id'] ?? null;
        abort_if($kelasId && !$kelas->find($kelasId), 404);

        $tarif = $unit ? SppTarif::find($unit->id) : null;
        $pratinjau = null;
        $tagihan = null;
        if ($unit) {
            if ($request->boolean('pratinjau')) {
                $siswa = $penerbit->calonTagihan($unit->id, $kelasId, $periode)->pluck('id');
                $potongan = $tarif ? $penerbit->potongan($unit->id, $periode, $siswa, $tarif->nominal)->sum() : 0;
                $pratinjau = [
                    'jumlah' => $siswa->count(),
                    'total' => $tarif ? $siswa->count() * $tarif->nominal - $potongan : null,
                    'potongan' => $potongan,
                ];
            }
            $tagihan = SppTagihan::where('departemen_id', $unit->id)->whereNull('jenis_iuran_id')->whereDate('periode', $periode)
                ->when($kelasId, fn (Builder $query) => $query->where('kelas', $kelas->find($kelasId)->nama_rombel))
                ->orderBy('nama_siswa')->orderBy('id')->paginate(25)->withQueryString();
        }

        return view('bendahara.spp', compact('instansi', 'unit', 'bulan', 'jatuhTempo', 'kelas', 'kelasId', 'tarif', 'pratinjau', 'tagihan'));
    }

    public function simpanTarif(Request $request, TerbitkanTagihanSpp $penerbit, ReferensiPembayaran $referensiPembayaran)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'nominal' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'total_pembayaran' => ['nullable', 'required_with:jumlah_cicilan,mulai_tagihan', 'integer', 'between:1,120000000000'],
            'jumlah_cicilan' => ['nullable', 'required_with:total_pembayaran,mulai_tagihan', 'integer', 'between:1,120'],
            'mulai_tagihan' => ['nullable', 'required_with:total_pembayaran,jumlah_cicilan', 'date_format:Y-m'],
        ]);
        $unit = $this->instansi($request)->findOrFail($data['departemen_id']);
        if (isset($data['total_pembayaran']) && (int) $data['total_pembayaran'] !== (int) $data['nominal'] * (int) $data['jumlah_cicilan']) {
            throw ValidationException::withMessages(['nominal' => 'Nominal per bulan dikali jumlah cicilan harus sama dengan total pembayaran.']);
        }
        $dariPengaturan = $request->boolean('kembali_ke_tarif');
        $jumlah = DB::transaction(function () use ($unit, $data, $dariPengaturan, $penerbit, $request, $referensiPembayaran) {
            $unit = Departemen::lockForUpdate()->findOrFail($unit->id);
            $setupAwal = !$unit->spp_jenis_terdaftar || !SppTarif::whereKey($unit->id)->exists();
            if ($dariPengaturan) {
                $pengaturan = ['spp_jenis_terdaftar' => true];
                foreach ($request->validate($referensiPembayaran->aturan($unit->id)) as $kolom => $kode) {
                    $pengaturan['spp_'.$kolom] = $kode;
                }
                $unit->update($pengaturan);
            }
            SppTarif::updateOrCreate(['departemen_id' => $unit->id], [
                'nominal' => $data['nominal'],
                'total_pembayaran' => $data['total_pembayaran'] ?? null,
                'jumlah_cicilan' => $data['jumlah_cicilan'] ?? null,
                'mulai_tagihan' => isset($data['mulai_tagihan']) ? $data['mulai_tagihan'].'-01' : null,
            ]);
            if ($dariPengaturan && $setupAwal) {
                $bulan = today();
                return $penerbit->terbitkan($unit->id, $bulan->copy()->startOfMonth()->toDateString(), $bulan->copy()->endOfMonth()->toDateString());
            }
            return 0;
        }, 3);

        return redirect()->route($dariPengaturan ? 'bendahara.besar-pembayaran' : 'bendahara.spp', ['departemen_id' => $unit->id])
            ->with('success', $jumlah ? "Tarif SPP disimpan dan {$jumlah} tagihan bulan berjalan diterbitkan." : 'Tarif SPP disimpan.');
    }

    public function terbitkan(Request $request, TerbitkanTagihanSpp $penerbit)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'bulan' => ['required', 'date_format:Y-m'],
            'kelas_id' => ['nullable', 'uuid'],
            'jatuh_tempo' => ['required', 'date_format:Y-m-d'],
            'nominal_pratinjau' => ['required', 'integer', 'min:1'],
            'jumlah_pratinjau' => ['required', 'integer', 'min:1'],
            'total_pratinjau' => ['nullable', 'integer', 'min:0'],
        ]);
        $unit = $this->instansi($request)->findOrFail($data['departemen_id']);
        $kelasId = $data['kelas_id'] ?? null;
        abort_if($kelasId && !Kelas::where('departemen_id', $unit->id)->whereKey($kelasId)->exists(), 404);

        $periode = $data['bulan'].'-01';
        $jumlah = $penerbit->terbitkan($unit->id, $periode, $data['jatuh_tempo'], $kelasId, $request->user('bendahara')->id, $data);

        return redirect()->route('bendahara.spp', ['departemen_id' => $unit->id, 'bulan' => $data['bulan']])
            ->with('success', $jumlah ? "{$jumlah} tagihan SPP diterbitkan." : 'Seluruh siswa dalam pilihan ini sudah memiliki tagihan, atau belum ada siswa aktif.');
    }

    private function instansi(Request $request): Builder
    {
        return $request->user('bendahara')->instansiAktif();
    }
}
