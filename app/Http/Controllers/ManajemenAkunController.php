<?php

namespace App\Http\Controllers;

use App\Http\Requests\ManajemenAkun\StoreAdminUserRequest;
use App\Http\Requests\ManajemenAkun\UpdateAdminUserRequest;
use App\Models\AdminUser;
use App\Models\BendaharaAccount;
use App\Models\Departemen;
use App\Models\Guru;
use App\Services\Security\SecurityLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ManajemenAkunController extends Controller
{
    public function index()
    {
        $akuns = AdminUser::with('departemen')
            ->orderByRaw("CASE WHEN role = 'departemen' THEN 1 ELSE 0 END")
            ->orderBy('nama_lengkap')
            ->get();

        $departemens = Departemen::where('status', 'Aktif')
            ->orderBy('nama_departemen')
            ->get();

        $bendaharas = BendaharaAccount::with(['guru', 'departemens'])->orderBy('username')->get();
        $petugasTersedia = Guru::where('status', 'Aktif')->whereNotNull('username')->whereNotNull('password')
            ->whereNotIn('id', $bendaharas->pluck('guru_id')->filter())
            ->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nip', 'jabatan', 'username']);

        return view('manajemen-akun.index', compact('akuns', 'departemens', 'bendaharas', 'petugasTersedia'));
    }

    public function store(StoreAdminUserRequest $request)
    {
        $validated = $request->validated();

        $akun = AdminUser::create([
            'nama_lengkap'  => $validated['nama_lengkap'],
            'username'      => $validated['username'],
            'password'      => Hash::make($validated['password']),
            'role'          => $validated['role'],
            'departemen_id' => $validated['role'] === 'departemen' ? $validated['departemen_id'] : null,
        ]);

        SecurityLogService::log('admin.account.create', 'admin', Auth::guard('web')->id(), $akun->username, [
            'role'          => $akun->role,
            'departemen_id' => $akun->departemen_id,
        ]);

        return redirect()->route('manajemen-akun.index')
            ->with('success', "Akun admin '{$akun->nama_lengkap}' berhasil ditambahkan!");
    }

    public function update(UpdateAdminUserRequest $request, AdminUser $manajemenAkun)
    {
        $validated = $request->validated();

        $data = [
            'nama_lengkap'  => $validated['nama_lengkap'],
            'username'      => $validated['username'],
            'role'          => $validated['role'],
            'departemen_id' => $validated['role'] === 'departemen' ? $validated['departemen_id'] : null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $manajemenAkun->update($data);

        SecurityLogService::log('admin.account.update', 'admin', Auth::guard('web')->id(), $manajemenAkun->username, [
            'role'          => $manajemenAkun->role,
            'departemen_id' => $manajemenAkun->departemen_id,
        ]);

        return redirect()->route('manajemen-akun.index')
            ->with('success', "Akun admin '{$manajemenAkun->nama_lengkap}' berhasil diperbarui!");
    }

    public function destroy(AdminUser $manajemenAkun)
    {
        if (Auth::guard('web')->id() === $manajemenAkun->id) {
            return redirect()->route('manajemen-akun.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $username = $manajemenAkun->username;
        $manajemenAkun->delete();

        SecurityLogService::log('admin.account.delete', 'admin', Auth::guard('web')->id(), $username);

        return redirect()->route('manajemen-akun.index')
            ->with('success', "Akun admin '{$username}' berhasil dihapus!");
    }
}
