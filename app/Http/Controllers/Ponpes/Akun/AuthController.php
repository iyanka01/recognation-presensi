<?php

namespace App\Http\Controllers\Ponpes\Akun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('ponpes.auth.login', [
            'profil' => DB::table('ponpes_pengaturan')->select('nama', 'logo', 'latar_login')->find(1),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:255',
        ]);

        if (!Auth::guard('ponpes')->attempt($credentials)) {
            return back()->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->route('ponpes.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('ponpes')->logout();
        $request->session()->regenerate(true);

        return redirect()->route('ponpes.login');
    }

    public function passwordForm()
    {
        return view('ponpes.akun.index');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password:ponpes',
            'password' => 'required|string|min:12|max:255|confirmed',
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'current_password.current_password' => 'Kata sandi saat ini salah.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Kata sandi baru harus minimal 12 karakter.',
            'password.max' => 'Kata sandi baru maksimal 255 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);
        $request->user('ponpes')->update(['password' => $data['password']]);
        $request->session()->regenerate(true);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}
