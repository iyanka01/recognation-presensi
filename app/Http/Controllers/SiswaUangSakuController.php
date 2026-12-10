<?php

namespace App\Http\Controllers;

use App\Models\UangSakuMutasi;
use App\Models\UangSakuPengajuan;
use App\Models\UangSakuRekening;
use App\Services\Keuangan\SaldoUangSaku;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class SiswaUangSakuController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $request->user('siswa');
        $unit = $siswa->kelas?->departemen;
        $rekening = UangSakuRekening::where('siswa_id', $siswa->id)->with('departemen')->get();
        $rekeningIds = $rekening->modelKeys();
        $mutasi = UangSakuMutasi::whereIn('uang_saku_rekening_id', $rekeningIds)->latest('id')->paginate(12, ['*'], 'mutasi');
        $pengajuan = UangSakuPengajuan::whereIn('uang_saku_rekening_id', $rekeningIds)->latest('id')->paginate(8, ['*'], 'pengajuan');
        $requestId = (string) Str::uuid();

        return view('siswa-portal.keuangan.uang-saku', compact('unit', 'rekening', 'mutasi', 'pengajuan', 'requestId'));
    }

    public function store(Request $request, SaldoUangSaku $saldo)
    {
        $data = $request->validate([
            'request_id' => ['required', 'uuid'],
            'nominal' => ['required', 'integer', 'between:1,1000000000'],
            'tanggal_transfer' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $siswa = $request->user('siswa');
        $unit = $siswa->kelas?->departemen;
        abort_unless($unit?->status === 'Aktif' && $unit->spp_nomor_rekening, 404);

        $path = $request->file('bukti')->store('uang-saku/bukti', 'local');
        if (!$path) {
            throw ValidationException::withMessages(['bukti' => 'Bukti belum tersimpan. Silakan unggah kembali.']);
        }
        try {
            $baru = DB::transaction(function () use ($saldo, $unit, $siswa, $data, $path) {
                $rekening = $saldo->rekening($siswa->id, $unit->id);
                if (UangSakuPengajuan::where('uang_saku_rekening_id', $rekening->id)->where('request_id', $data['request_id'])->exists()) {
                    return false;
                }
                if (UangSakuPengajuan::where('uang_saku_rekening_id', $rekening->id)->where('status', 'menunggu')->exists()) {
                    throw ValidationException::withMessages(['bukti' => 'Masih ada isi saldo yang menunggu verifikasi.']);
                }
                UangSakuPengajuan::create([
                    'uang_saku_rekening_id' => $rekening->id, 'request_id' => $data['request_id'], 'nominal' => $data['nominal'],
                    'tanggal_transfer' => $data['tanggal_transfer'], 'bukti' => $path, 'status' => 'menunggu',
                ]);
                return true;
            }, 3);
        } catch (Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }

        if (!$baru) {
            Storage::disk('local')->delete($path);
        }

        return redirect()->route('siswa.keuangan.uang-saku')->with('success', 'Pengajuan isi saldo diterima untuk verifikasi.');
    }
}
