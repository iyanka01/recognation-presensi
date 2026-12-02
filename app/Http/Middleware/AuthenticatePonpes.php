<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatePonpes
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('ponpes')->guest()) {
            return redirect()->route('ponpes.login');
        }

        return $next($request);
    }
}
