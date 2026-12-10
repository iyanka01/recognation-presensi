<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Siswa;
use App\Models\SppKeringanan;
use App\Models\SppTagihan;
use App\Services\Keuangan\PesanKeuangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KeringananSppController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);
        $bulan = $filter['bulan'] ?? today()->format('Y-m');
        $daftar = $unit ? SppKeringanan::where('departemen_id', $unit->id)->whereDate('periode', $bulan.'-01')
            ->with('siswa')->orderByDesc('id')->paginate(20)->withQueryString() : null;

        return view('bendahara.keringanan-spp', compact('instansi', 'unit', 'bulan', 'daftar'));
    }

    public function store(Request $request, PesanKeuangan $pesan)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'bulan' => ['required', 'date_format:Y-m'],
            'nis' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:potongan,bebas'],
            'potongan' => ['exclude_unless:jenis,potongan', 'required', 'integer', 'between:1,1000000000'],
            'alasan' => ['required', 'string', 'max:250'],
            'kirim_whatsapp' => ['sometimes', 'boolean'],
        ]);
        $akun = $request->user('bendahara');
        $unit = $akun->instansiAktif()->findOrFail($data['departemen_id']);
        $periode = $data['bulan'].'-01';

        $catatan = DB::transaction(function () use ($akun, $unit, $data, $periode) {
            Departemen::lockForUpdate()->findOrFail($unit->id);
            $siswa = Siswa::where('nis', $data['nis'])->where('status', 'Aktif')
                ->whereHas('kelas', fn (Builder $kelas) => $kelas->where('departemen_id', $unit->id))
                ->lockForUpdate()->first();
            if (!$siswa) {
                throw ValidationException::withMessages(['nis' => 'Siswa aktif dengan NIS tersebut tidak ditemukan di instansi ini.']);
            }
            $this->pastikanBelumTerbit($siswa->id, $periode);

            $catatan = SppKeringanan::where('departemen_id', $unit->id)->where('siswa_id', $siswa->id)->whereDate('periode', $periode)->first()
                ?? new SppKeringanan(['siswa_id' => $siswa->id, 'periode' => $periode]);
            $catatan->fill([
                'departemen_id' => $unit->id,
                'bendahara_account_id' => $akun->id,
                'bebas' => $data['jenis'] === 'bebas',
                'potongan' => $data['potongan'] ?? 0,
                'alasan' => $data['alasan'],
            ])->save();
            return $catatan;
        }, 3);

        $respon = redirect()->route('bendahara.keringanan', ['departemen_id' => $unit->id, 'bulan' => $data['bulan']])
            ->with('success', 'Keringanan SPP disimpan.');
        if ($request->boolean('kirim_whatsapp') && ($catatan->wasRecentlyCreated || $catatan->wasChanged(['bebas', 'potongan', 'alasan']))) {
            $terkirim = $pesan->beasiswa($catatan);
            return $respon->with($terkirim ? 'success' : 'error', $terkirim
                ? 'Keringanan disimpan dan notifikasi WhatsApp dikirim.'
                : 'Keringanan disimpan, tetapi pengiriman WhatsApp belum berhasil.');
        }

        return $respon;
    }

    public function destroy(Request $request, int $id)
    {
        $akun = $request->user('bendahara');
        $catatan = SppKeringanan::whereIn('departemen_id', $akun->instansiAktif()->select('departemen.id'))->findOrFail($id);
        DB::transaction(function () use ($catatan) {
            Departemen::lockForUpdate()->findOrFail($catatan->departemen_id);
            $this->pastikanBelumTerbit($catatan->siswa_id, $catatan->periode->toDateString());
            $catatan->delete();
        });

        return redirect()->route('bendahara.keringanan', [
            'departemen_id' => $catatan->departemen_id, 'bulan' => $catatan->periode->format('Y-m'),
        ])->with('success', 'Keringanan SPP dibatalkan.');
    }

    private function pastikanBelumTerbit(string $siswaId, string $periode): void
    {
        if (SppTagihan::where('siswa_id', $siswaId)->whereNull('jenis_iuran_id')->whereDate('periode', $periode)->exists()) {
            throw ValidationException::withMessages(['bulan' => 'SPP bulan ini sudah terbit. Nominal tagihan yang terbit terkunci.']);
        }
    }
}
