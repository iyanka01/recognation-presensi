<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReferensiController extends Controller
{
    public const JUDUL = [
        'tahun-buku' => 'Tahun Buku',
        'kode-rekening' => 'Pos Keuangan',
        'sumber-dana' => 'Sumber Dana',
    ];

    public function index(Request $request, string $jenis)
    {
        $filter = $request->validate(['departemen_id' => ['nullable', 'uuid']]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);

        $judul = self::JUDUL[$jenis];
        $daftar = DB::table('keuangan_referensis')->where('departemen_id', $unit?->id)
            ->where('jenis', $jenis)->orderBy('kode')->paginate(20)->withQueryString();

        return view('bendahara.referensi', compact('judul', 'jenis', 'instansi', 'unit', 'daftar'));
    }

    public function store(Request $request, string $jenis, ?int $id = null)
    {
        $request->merge(['jenis_form' => $jenis]);
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'kode' => ['required', 'regex:/^[A-Za-z0-9._-]+$/', 'max:24'],
            'nama' => ['required', 'string', 'max:120'],
            'arus_kas' => ['exclude_unless:jenis_form,kode-rekening', 'nullable', 'in:pemasukan,pengeluaran'],
            'mulai' => ['exclude_unless:jenis_form,tahun-buku', 'required', 'date_format:Y-m-d'],
            'selesai' => ['exclude_unless:jenis_form,tahun-buku', 'required', 'date_format:Y-m-d', 'after_or_equal:mulai'],
        ]);

        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        try {
            DB::transaction(function () use ($unit, $jenis, $data, $id) {
                Departemen::lockForUpdate()->findOrFail($unit->id);
                $referensi = DB::table('keuangan_referensis');
                $lama = $id ? $this->baris($unit->id, $jenis, $id)->first() : null;
                abort_if($id && !$lama, 404);
                if ($lama && ($lama->kode !== $data['kode'] || $lama->mulai !== ($data['mulai'] ?? null)
                    || $lama->selesai !== ($data['selesai'] ?? null)
                    || (isset($data['arus_kas']) && $lama->arus_kas !== $data['arus_kas'])) && $this->sudahDipakai($lama)) {
                    throw ValidationException::withMessages(['kode' => 'Referensi sudah dipakai. Hanya nama yang dapat diubah.']);
                }
                if ($jenis === 'tahun-buku') {
                    $tumpangTindih = (clone $referensi)->where('departemen_id', $unit->id)->where('jenis', $jenis)
                        ->when($id, fn ($q) => $q->where('id', '!=', $id))
                        ->where('mulai', '<=', $data['selesai'])->where('selesai', '>=', $data['mulai'])->exists();
                    if ($tumpangTindih) {
                        throw ValidationException::withMessages(['mulai' => 'Periode ini bertumpang tindih dengan tahun buku yang sudah ada.']);
                    }
                }

                $nilai = [
                    'departemen_id' => $unit->id, 'jenis' => $jenis, 'kode' => $data['kode'], 'nama' => $data['nama'],
                    'mulai' => $data['mulai'] ?? null, 'selesai' => $data['selesai'] ?? null,
                    'arus_kas' => $data['arus_kas'] ?? $lama?->arus_kas,
                    'updated_at' => now(),
                ];
                if ($id) {
                    $this->baris($unit->id, $jenis, $id)->update($nilai);
                } else {
                    $referensi->insert($nilai + ['created_at' => now()]);
                }
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['kode' => 'Kode ini sudah dipakai di instansi tersebut.']);
        }

        return redirect()->route('bendahara.referensi', [$jenis, 'departemen_id' => $unit->id])->with('success', 'Referensi tersimpan.');
    }
    public function destroy(Request $request, string $jenis, int $id)
    {
        $data = $request->validate(['departemen_id' => ['required', 'uuid']]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::transaction(function () use ($unit, $jenis, $id) {
            Departemen::lockForUpdate()->findOrFail($unit->id);
            $query = $this->baris($unit->id, $jenis, $id);
            $item = $query->first();
            abort_unless($item, 404);
            if ($this->sudahDipakai($item)) {
                throw ValidationException::withMessages(['referensi' => 'Referensi sudah dipakai pada jenis pembayaran atau transaksi.']);
            }
            $query->delete();
        }, 3);

        return redirect()->route('bendahara.referensi', [$jenis, 'departemen_id' => $unit->id])->with('success', 'Referensi dihapus.');
    }

    private function baris(string $unit, string $jenis, int $id)
    {
        return DB::table('keuangan_referensis')->where('departemen_id', $unit)->where('jenis', $jenis)->where('id', $id);
    }

    private function sudahDipakai(object $item): bool
    {
        if ($item->jenis !== 'tahun-buku') {
            $kolom = $item->jenis === 'kode-rekening' ? 'kode_rekening' : 'kode_sumber_dana';
            if (DB::table('departemen')->where('id', $item->departemen_id)->where('spp_'.$kolom, $item->kode)->exists()
                || DB::table('jenis_iurans')->where('departemen_id', $item->departemen_id)->where($kolom, $item->kode)->exists()) {
                return true;
            }
        }
        foreach (['spp_pembayarans' => 'tanggal_bayar', 'keuangan_pengeluarans' => 'tanggal'] as $tabel => $tanggal) {
            $query = DB::table($tabel)->where('departemen_id', $item->departemen_id);
            if ($item->jenis === 'tahun-buku') {
                $query->whereBetween($tanggal, [$item->mulai, $item->selesai]);
            } else {
                $query->where($item->jenis === 'kode-rekening' ? 'kode_rekening' : 'kode_sumber_dana', $item->kode);
            }
            if ($query->exists()) {
                return true;
            }
        }

        return false;
    }
}
