<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\KeuanganPengeluaran;
use App\Services\Keuangan\SaldoInstansi;
use App\Services\Keuangan\NomorKuitansi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class KasController extends Controller
{
    private const REFERENSI = [
        'kode_rekening' => 'kode-rekening',
        'kode_sumber_dana' => 'sumber-dana',
    ];

    public function index(Request $request, SaldoInstansi $saldo)
    {
        return view('bendahara.kas', $this->dataInstansi($request, $saldo));
    }

    public function pengeluaran(Request $request, SaldoInstansi $saldo)
    {
        $data = $this->dataInstansi($request, $saldo);
        $daftar = $data['unit'] ? KeuanganPengeluaran::where('departemen_id', $data['unit']->id)
            ->orderByDesc('tanggal')->orderByDesc('id')->paginate(20)->withQueryString() : null;

        $guru = $data['unit']?->gurus()->orderBy('nama_lengkap')->get() ?? collect();

        $referensi = DB::table('keuangan_referensis')->where('departemen_id', $data['unit']?->id)
            ->whereIn('jenis', self::REFERENSI)->where(fn ($q) => $q->whereNull('arus_kas')->orWhere('arus_kas', 'pengeluaran'))->orderBy('kode')->get()->groupBy('jenis');

        return view('bendahara.pengeluaran', $data + ['daftar' => $daftar, 'guru' => $guru, 'referensi' => $referensi, 'requestId' => (string) Str::uuid()]);
    }

    public function saldoAwal(Request $request)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'sumber' => ['required', Rule::in(array_keys(SaldoInstansi::SUMBER))],
            'nominal' => ['required', 'integer', 'between:0,1000000000000'],
        ]);
        $akun = $request->user('bendahara');
        $unit = $akun->instansiAktif()->findOrFail($data['departemen_id']);

        DB::transaction(function () use ($akun, $unit, $data) {
            Departemen::lockForUpdate()->findOrFail($unit->id);
            $query = DB::table('keuangan_saldo_awals')->where('departemen_id', $unit->id)->where('sumber', $data['sumber']);
            if ($query->exists()) {
                throw ValidationException::withMessages(['nominal' => 'Saldo awal sumber dana ini sudah ditetapkan.']);
            }
            DB::table('keuangan_saldo_awals')->insert([
                'departemen_id' => $unit->id, 'bendahara_account_id' => $akun->id,
                'sumber' => $data['sumber'], 'nominal' => $data['nominal'],
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        return redirect()->route('bendahara.kas', ['departemen_id' => $unit->id])->with('success', 'Saldo awal dicatat.');
    }

    public function simpanPengeluaran(Request $request, SaldoInstansi $saldo, NomorKuitansi $nomor)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'sumber' => ['required', Rule::in(array_keys(SaldoInstansi::SUMBER))],
            'nominal' => ['required', 'integer', 'between:1,1000000000000'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'kategori' => ['required', 'string', 'max:80'],
            'kode_rekening' => ['nullable', 'string', 'max:24'],
            'kode_sumber_dana' => ['nullable', 'string', 'max:24'],
            'nama_penerima' => ['nullable', 'string', 'max:120', 'prohibits:guru_ids'],
            'guru_ids' => ['nullable', 'array', 'max:100', 'prohibits:nama_penerima'],
            'guru_ids.*' => ['required', 'uuid', 'distinct'],
            'keterangan' => ['required', 'string', 'max:255'],
            'request_id' => ['required', 'uuid'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $akun = $request->user('bendahara');
        $unit = $akun->instansiAktif()->findOrFail($data['departemen_id']);

        $guruIds = $data['guru_ids'] ?? [];
        $guru = $unit->gurus()->whereIn('guru.id', $guruIds)->orderBy('nama_lengkap')->get();
        if ($guru->count() !== count($guruIds)) {
            throw ValidationException::withMessages(['guru_ids' => 'Pilih guru atau staf dari instansi ini.']);
        }
        $nama = $data['nama_penerima'] ?? null;
        $perOrang = (int) $data['nominal'];
        $data['nominal'] = $perOrang * max(1, $guru->count());
        $data['penerima'] = $nama ? [['nama' => $nama, 'nominal' => $perOrang]]
            : $guru->map(fn ($orang) => ['nama' => $orang->nama_lengkap, 'nominal' => $perOrang])->all();
        unset($data['nama_penerima'], $data['guru_ids']);

        $disk = Storage::disk('local');
        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('keuangan/pengeluaran', 'local');
            if (!$path) {
                throw ValidationException::withMessages(['bukti' => 'Bukti belum tersimpan. Silakan unggah kembali.']);
            }
        }
        $data['bukti'] = $path;
        try {
            $baru = DB::transaction(function () use ($saldo, $akun, $unit, $data, $nomor) {
                Departemen::lockForUpdate()->findOrFail($unit->id);
                if (KeuanganPengeluaran::where('departemen_id', $unit->id)->where('request_id', $data['request_id'])->exists()) {
                    return false;
                }
                foreach (self::REFERENSI as $kolom => $jenis) {
                    if (isset($data[$kolom]) && !DB::table('keuangan_referensis')->where('departemen_id', $unit->id)
                        ->where('jenis', $jenis)->where('kode', $data[$kolom])
                        ->where(fn ($q) => $q->whereNull('arus_kas')->orWhere('arus_kas', 'pengeluaran'))->exists()) {
                        throw ValidationException::withMessages([$kolom => 'Pilih referensi dari instansi ini.']);
                    }
                }

                if ($data['nominal'] > $saldo->ringkasan($unit->id)[$data['sumber']]['saldo']) {
                    throw ValidationException::withMessages(['nominal' => 'Nominal pengeluaran melebihi saldo tersedia sumber dana.']);
                }
                KeuanganPengeluaran::create($data + $nomor->buat($unit, $data['tanggal'], pengeluaran: true) + [
                    'bendahara_account_id' => $akun->id,
                ]);

                return true;
            }, 3);
        } catch (Throwable $error) {
            if ($path) {
                $disk->delete($path);
            }
            throw $error;
        }
        if (!$baru && $path) {
            $disk->delete($path);
        }

        return redirect()->route('bendahara.pengeluaran', ['departemen_id' => $unit->id])->with('success', 'Pengeluaran tercatat.');
    }

    public function kuitansiPengeluaran(Request $request, int $id)
    {
        $instansi = $request->user('bendahara')->instansiAktif()->pluck('departemen.id');
        $pengeluaran = KeuanganPengeluaran::with('departemen')->whereIn('departemen_id', $instansi)->findOrFail($id);
        $urutan = $request->validate(['penerima' => ['nullable', 'integer', 'min:1']])['penerima'] ?? null;
        $penerima = $pengeluaran->penerima ?? [];
        abort_if($urutan !== null && !isset($penerima[$urutan - 1]), 404);
        if ($urutan !== null) {
            $penerima = [$penerima[$urutan - 1]];
        }

        return response()->view('bendahara.kuitansi-pengeluaran', compact('pengeluaran', 'penerima', 'urutan'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function buktiPengeluaran(Request $request, int $id)
    {
        $item = KeuanganPengeluaran::whereIn('departemen_id', $request->user('bendahara')->instansiAktif()->select('departemen.id'))
            ->findOrFail($id);
        $disk = Storage::disk('local');
        abort_unless($item->bukti && $disk->exists($item->bukti), 404);

        return $disk->download($item->bukti, null, ['Cache-Control' => 'private, no-store']);
    }

    private function dataInstansi(Request $request, SaldoInstansi $saldo): array
    {
        $data = $request->validate(['departemen_id' => ['nullable', 'uuid']]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($data['departemen_id']) ? $instansi->find($data['departemen_id']) : $instansi->first();
        abort_if(isset($data['departemen_id']) && !$unit, 404);

        return ['instansi' => $instansi, 'unit' => $unit, 'ringkasan' => $unit ? $saldo->ringkasan($unit->id) : []];
    }
}
