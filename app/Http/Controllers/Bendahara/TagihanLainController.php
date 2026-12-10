<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\JenisIuran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SppTagihan;
use App\Services\Keuangan\ReferensiPembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TagihanLainController extends Controller
{
    public function jenisPembayaran(Request $request)
    {
        $data = $request->validate(['departemen_id' => ['nullable', 'uuid']]);
        if (isset($data['departemen_id'])) {
            $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        }

        return redirect()->route('bendahara.besar-pembayaran', $data);
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'jenis_iuran_id' => ['nullable', 'integer', 'min:1'],
            'kelas_id' => ['nullable', 'uuid'],
            'nis' => ['nullable', 'string', 'max:100'],
            'jatuh_tempo' => ['nullable', 'date_format:Y-m-d'],
            'pratinjau' => ['nullable', 'boolean'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($data['departemen_id']) ? $instansi->find($data['departemen_id']) : $instansi->first();
        abort_if(isset($data['departemen_id']) && !$unit, 404);
        $jenis = $unit ? JenisIuran::where('departemen_id', $unit->id)->orderBy('nama')->get() : collect();
        $pilihan = isset($data['jenis_iuran_id']) ? $jenis->find($data['jenis_iuran_id']) : null;
        abort_if(isset($data['jenis_iuran_id']) && !$pilihan, 404);
        $kelas = $unit ? Kelas::where('departemen_id', $unit->id)->orderBy('nama_rombel')->get() : collect();
        abort_if(isset($data['kelas_id']) && !$kelas->find($data['kelas_id']), 404);
        $pratinjau = $pilihan?->nominal && $request->boolean('pratinjau') ? $this->calon($pilihan, $data)->count() : null;
        $tagihan = $unit ? SppTagihan::where('departemen_id', $unit->id)->whereNotNull('jenis_iuran_id')
            ->when($pilihan, fn (Builder $query) => $query->where('jenis_iuran_id', $pilihan->id))
            ->latest('id')->paginate(20)->withQueryString() : null;

        return view('bendahara.tagihan-lain', compact('instansi', 'unit', 'jenis', 'pilihan', 'kelas', 'pratinjau', 'tagihan', 'data'));
    }

    public function daftarSpp(Request $request, ReferensiPembayaran $referensi)
    {
        $data = $request->validate(['departemen_id' => ['required', 'uuid']]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::transaction(function () use ($request, $unit, $referensi) {
            $unit = Departemen::lockForUpdate()->findOrFail($unit->id);
            $data = $request->validate($referensi->aturan($unit->id));
            $nilai = ['spp_jenis_terdaftar' => true];
            foreach ($data as $kolom => $kode) {
                $nilai['spp_'.$kolom] = $kode;
            }
            $unit->update($nilai);
        }, 3);

        return redirect()->route('bendahara.jenis-pembayaran', ['departemen_id' => $unit->id])
            ->with('success', 'SPP ditambahkan sebagai jenis pembayaran.');
    }

    public function simpanJenis(Request $request, ReferensiPembayaran $referensi, ?int $id = null)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'nama' => ['required', 'string', 'max:120'],
        ]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        $terpadu = $request->boolean('pengaturan_terpadu');
        if ($terpadu) {
            $data += $request->validate(['nominal' => ['required', 'integer', 'between:1,1000000000']]);
        }
        try {
            $jenis = DB::transaction(function () use ($unit, $request, $referensi, $data, $id) {
                Departemen::lockForUpdate()->findOrFail($unit->id);
                $nilai = $data + $request->validate($referensi->aturan($unit->id));
                if ($id) {
                    $jenis = JenisIuran::where('departemen_id', $unit->id)->findOrFail($id);
                    $jenis->update($nilai);

                    return $jenis;
                }

                return JenisIuran::create($nilai);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nama' => 'Jenis tagihan ini sudah ada di instansi tersebut.']);
        }

        if ($terpadu) {
            if (!$id) {
                return redirect()->route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'biaya_awal' => $jenis->id])
                    ->with('success', 'Iuran tersimpan. Pilih siswa atau kelas dan jatuh tempo untuk menerbitkan tagihan.');
            }
            return redirect()->route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id])->with('success', 'Iuran diperbarui.');
        }

        if (!$id) {
            return redirect()->to(route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]).'#atur-iuran-'.$jenis->id)
                ->with('success', 'Jenis pembayaran disimpan. Lanjutkan dengan mengisi nominalnya.');
        }

        return redirect()->route('bendahara.jenis-pembayaran', ['departemen_id' => $unit->id])->with('success', 'Jenis pembayaran disimpan.');
    }

    public function simpanNominal(Request $request, int $id)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'nominal' => ['required', 'integer', 'between:1,1000000000'],
        ]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::transaction(function () use ($unit, $id, $data) {
            Departemen::lockForUpdate()->findOrFail($unit->id);
            JenisIuran::where('departemen_id', $unit->id)->findOrFail($id)->update(['nominal' => $data['nominal']]);
        }, 3);

        if ($request->boolean('lanjut_terbitkan')) {
            return redirect()->to(route('bendahara.tagihan-lain', ['departemen_id' => $unit->id, 'jenis_iuran_id' => $id]).'#terbitkan-iuran')
                ->with('success', 'Nominal tersimpan. Pilih sasaran dan jatuh tempo tagihan.');
        }

        return redirect()->route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id])->with('success', 'Nominal pembayaran disimpan.');
    }

    public function hapusJenis(Request $request, int $id)
    {
        $data = $request->validate(['departemen_id' => ['required', 'uuid']]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::transaction(function () use ($unit, $id) {
            Departemen::lockForUpdate()->findOrFail($unit->id);
            $jenis = JenisIuran::where('departemen_id', $unit->id)->findOrFail($id);
            if (SppTagihan::where('jenis_iuran_id', $id)->exists()) {
                throw ValidationException::withMessages(['jenis' => 'Jenis pembayaran sudah dipakai pada tagihan.']);
            }
            $jenis->delete();
        }, 3);

        return redirect()->route('bendahara.jenis-pembayaran', ['departemen_id' => $unit->id])->with('success', 'Jenis pembayaran dihapus.');
    }

    public function hapusSpp(Request $request)
    {
        $data = $request->validate(['departemen_id' => ['required', 'uuid']]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::transaction(function () use ($unit) {
            $unit = Departemen::lockForUpdate()->findOrFail($unit->id);
            if (SppTagihan::where('departemen_id', $unit->id)->whereNull('jenis_iuran_id')->exists()) {
                throw ValidationException::withMessages(['jenis' => 'SPP sudah dipakai pada tagihan.']);
            }
            $unit->update(['spp_jenis_terdaftar' => false, 'spp_kode_rekening' => null, 'spp_kode_sumber_dana' => null]);
        }, 3);

        return redirect()->route('bendahara.jenis-pembayaran', ['departemen_id' => $unit->id])->with('success', 'Jenis SPP dihapus.');
    }

    public function terbitkan(Request $request)
    {
        $data = $request->validate([
            'jenis_iuran_id' => ['required', 'integer', 'min:1'],
            'kelas_id' => ['nullable', 'uuid'],
            'nis' => ['nullable', 'string', 'max:100'],
            'jatuh_tempo' => ['required', 'date_format:Y-m-d'],
            'nominal_pratinjau' => ['required', 'integer', 'min:1'],
            'jumlah_pratinjau' => ['required', 'integer', 'min:1'],
        ]);
        $akun = $request->user('bendahara');
        $jenis = JenisIuran::whereIn('departemen_id', $akun->instansiAktif()->select('departemen.id'))
            ->findOrFail($data['jenis_iuran_id']);
        abort_if(isset($data['kelas_id']) && !Kelas::where('departemen_id', $jenis->departemen_id)
            ->whereKey($data['kelas_id'])->exists(), 404);

        $jumlah = DB::transaction(function () use ($akun, $jenis, $data) {
            Departemen::lockForUpdate()->findOrFail($jenis->departemen_id);
            $jenis = JenisIuran::lockForUpdate()->findOrFail($jenis->id);
            if ($jenis->nominal === null) {
                throw ValidationException::withMessages(['jenis_iuran_id' => 'Atur nominal di Pengaturan Pembayaran sebelum menerbitkan tagihan.']);
            }
            $siswa = $this->calon($jenis, $data)->with('kelas')->orderBy('id')->lockForUpdate()->get();
            if ($siswa->isEmpty()) {
                return 0;
            }
            if ($siswa->count() !== (int) $data['jumlah_pratinjau'] || $jenis->nominal !== (int) $data['nominal_pratinjau']) {
                throw ValidationException::withMessages(['pratinjau' => 'Data berubah. Lihat pratinjau kembali sebelum menerbitkan.']);
            }

            foreach ($siswa as $anak) {
                SppTagihan::create([
                    'siswa_id' => $anak->id,
                    'departemen_id' => $jenis->departemen_id,
                    'bendahara_account_id' => $akun->id,
                    'jenis_iuran_id' => $jenis->id,
                    'nama_iuran' => $jenis->nama,
                    'nama_siswa' => $anak->nama_lengkap,
                    'nis' => $anak->nis,
                    'kelas' => $anak->kelas->nama_rombel,
                    'periode' => substr($data['jatuh_tempo'], 0, 7).'-01',
                    'jatuh_tempo' => $data['jatuh_tempo'],
                    'nominal' => $jenis->nominal,
                ]);
            }

            return $siswa->count();
        }, 3);

        return redirect()->route('bendahara.tagihan-lain', [
            'departemen_id' => $jenis->departemen_id,
            'jenis_iuran_id' => $jenis->id,
        ])->with('success', $jumlah ? "{$jumlah} tagihan diterbitkan." : 'Tidak ada tagihan baru untuk pilihan ini.');
    }

    private function calon(JenisIuran $jenis, array $data): Builder
    {
        return Siswa::where('status', 'Aktif')
            ->whereHas('kelas', fn (Builder $kelas) => $kelas->where('departemen_id', $jenis->departemen_id))
            ->when($data['kelas_id'] ?? null, fn (Builder $query, $kelasId) => $query->where('kelas_id', $kelasId))
            ->when($data['nis'] ?? null, fn (Builder $query, $nis) => $query->where('nis', $nis))
            ->whereNotIn('id', SppTagihan::where('jenis_iuran_id', $jenis->id)->whereNotNull('siswa_id')->select('siswa_id'));
    }
}
