<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePusatAdmin
{
    /**
     * Pastikan hanya Admin Pusat yang dapat mengakses rute ini.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user || (method_exists($user, 'isPusat') && !$user->isPusat())) {
            abort(403, 'Akses ditolak: Fitur ini hanya dapat diakses oleh Admin Pusat.');
        }

        return $next($request);
    }
}
