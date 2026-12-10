<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BendaharaAccount;
use App\Models\SppPembayaran;
use App\Models\SppPengajuan;
use App\Models\SppTagihan;
use App\Services\Security\SecurityLogService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    public function loginForm()
    {
        return view('bendahara.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['username' => 'required|string|max:255', 'password' => 'required|string|max:255']);
        $akun = BendaharaAccount::with('guru')->where('username', $data['username'])->first();
        $hash = $akun?->password ?? $akun?->guru?->password;

        if (!$akun?->aktif || $akun->guru?->status !== 'Aktif' || !$hash || !password_verify($data['password'], $hash)) {
            SecurityLogService::log('auth.login.failed', 'bendahara', $akun?->id, $data['username'], [], $request);
            return redirect()->route('bendahara.login')->withErrors([
                'username' => 'Username atau kata sandi tidak sesuai. Untuk aktivasi pertama, gunakan kata sandi Guru saat ini.',
            ])->withInput(['username' => $data['username']]);
        }

        Auth::guard('bendahara')->login($akun);
        $request->session()->regenerate();
        $request->session()->put('bendahara.versi', $akun->versi_sesi);
        SecurityLogService::log('auth.login.success', 'bendahara', $akun->id, $akun->username, [], $request);

        return redirect()->route($akun->password ? 'bendahara.dashboard' : 'bendahara.akun');
    }

    public function index(Request $request)
    {
        $akun = $request->user('bendahara');
        $cakupan = $akun->instansiAktif()->pluck('departemen.id');
        $awal = today()->startOfMonth();
        $akhir = $awal->copy()->addMonth();
        $ringkasan = [
            'penerimaan' => SppPembayaran::whereIn('departemen_id', $cakupan)
                ->whereHas('tagihans', fn ($tagihan) => $tagihan->whereNull('jenis_iuran_id'))
                ->where('tanggal_bayar', '>=', $awal->toDateString())
                ->where('tanggal_bayar', '<', $akhir->toDateString())->sum('total'),
            'sisa' => SppTagihan::whereIn('departemen_id', $cakupan)->whereNull('spp_pembayaran_id')
                ->whereNull('jenis_iuran_id')
                ->whereDate('periode', $awal->toDateString())->sum('nominal'),
            'menunggu' => SppPengajuan::whereIn('departemen_id', $cakupan)->where('status', 'menunggu')->count(),
        ];

        return view('bendahara.dashboard', compact('akun', 'ringkasan', 'awal'));
    }

    public function akun(Request $request)
    {
        return view('bendahara.akun', ['akun' => $request->user('bendahara')]);
    }

    public function update(Request $request)
    {
        $akun = $request->user('bendahara');
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('bendahara_accounts')->ignore($akun->id)],
            'password_sekarang' => ['required', 'string', 'max:255'],
            'password' => [Rule::requiredIf(!$akun->password), 'nullable', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);
        $hashSekarang = $akun->password ?? $akun->guru->password;
        if (!$hashSekarang || !password_verify($data['password_sekarang'], $hashSekarang)) {
            throw ValidationException::withMessages(['password_sekarang' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $passwordBaru = $data['password'] ?? null;
        if ($passwordBaru && $akun->guru->password && password_verify($passwordBaru, $akun->guru->password)) {
            throw ValidationException::withMessages(['password' => 'Gunakan kata sandi yang berbeda dari akun Guru.']);
        }

        try {
            $tersimpan = BendaharaAccount::whereKey($akun->id)->where('aktif', true)
                ->where('versi_sesi', $akun->versi_sesi)->update([
                'username' => $data['username'],
                'password' => $passwordBaru ? Hash::make($passwordBaru) : $akun->password,
                'versi_sesi' => $akun->versi_sesi + 1,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'Username ini sudah digunakan oleh akun Bendahara lain.']);
        }
        abort_unless($tersimpan, 409);
        $request->session()->regenerate();
        $request->session()->put('bendahara.versi', $akun->versi_sesi + 1);

        return redirect()->route('bendahara.dashboard')->with('success', 'Kredensial Bendahara disimpan.');
    }

    public function logout(Request $request)
    {
        Auth::guard('bendahara')->logout();
        $request->session()->forget('bendahara.versi');
        $request->session()->regenerate();

        return redirect()->route('bendahara.login');
    }
}
