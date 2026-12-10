<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BendaharaAccount;
use App\Models\Guru;
use App\Services\Security\SecurityLogService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ManajemenController extends Controller
{
    public function store(Request $request)
    {
        $data = $this->validasi($request, [
            'guru_id' => ['required', 'uuid', Rule::unique('bendahara_accounts')],
        ]);
        $guru = Guru::where('status', 'Aktif')->find($data['guru_id']);
        if (!$guru || blank($guru->username) || blank($guru->password)) {
            throw ValidationException::withMessages(['guru_id' => 'Pilih guru atau staf aktif yang sudah memiliki akun.']);
        }

        try {
            $akun = DB::transaction(function () use ($guru, $data) {
                $akun = BendaharaAccount::create([
                    'guru_id' => $guru->id,
                    'username' => $guru->username,
                    'semua_instansi' => $data['cakupan'] === 'semua',
                ]);
                $akun->departemens()->sync($akun->semua_instansi ? [] : $data['departemen_ids']);
                return $akun;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['guru_id' => 'Petugas atau username ini sudah terdaftar sebagai Bendahara.']);
        }
        $this->catat($request, $akun, 'bendahara.account.create');

        return back()->with('success', 'Akun Bendahara ditambahkan dan siap diaktivasi.');
    }

    public function update(Request $request, BendaharaAccount $akun)
    {
        $data = $this->validasi($request, [
            'aktif' => ['required', 'boolean'],
            'reset_kredensial' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($akun, $data) {
            $akun = BendaharaAccount::lockForUpdate()->findOrFail($akun->id);
            $akun->fill([
                'semua_instansi' => $data['cakupan'] === 'semua',
                'aktif' => $data['aktif'],
                'versi_sesi' => $akun->versi_sesi + 1,
            ]);
            if ($data['reset_kredensial'] ?? false) {
                $akun->password = null;
            }
            $akun->save();
            $akun->departemens()->sync($akun->semua_instansi ? [] : $data['departemen_ids']);
        });
        $this->catat($request, $akun, ($data['reset_kredensial'] ?? false) ? 'bendahara.account.reset' : 'bendahara.account.update');

        return back()->with('success', 'Akses Bendahara diperbarui. Petugas perlu masuk kembali.');
    }

    private function validasi(Request $request, array $aturan): array
    {
        return $request->validate($aturan + [
            'cakupan' => ['required', 'in:semua,terpilih'],
            'departemen_ids' => ['exclude_unless:cakupan,terpilih', 'required', 'array', 'min:1'],
            'departemen_ids.*' => ['uuid', 'distinct', Rule::exists('departemen', 'id')->where('status', 'Aktif')],
        ]);
    }

    private function catat(Request $request, BendaharaAccount $akun, string $aksi): void
    {
        SecurityLogService::log($aksi, 'admin', $request->user('web')->id, $akun->username, ['bendahara_id' => $akun->id], $request);
    }
}
