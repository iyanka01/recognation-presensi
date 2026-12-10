<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateBendahara
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('bendahara');
        $akun = $guard->user()?->fresh(['guru']);

        if (!$akun || !$akun->aktif || $akun->guru?->status !== 'Aktif'
            || $request->session()->get('bendahara.versi') !== $akun->versi_sesi) {
            $guard->logout();
            return redirect()->route('bendahara.login');
        }

        $guard->setUser($akun);
        if (!$akun->password && !$request->routeIs('bendahara.akun', 'bendahara.akun.update', 'bendahara.logout')) {
            return redirect()->route('bendahara.akun');
        }

        return $next($request);
    }
}
