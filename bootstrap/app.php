<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/guru.php'));
            Route::middleware('web')->group(base_path('routes/admin.php'));
            Route::middleware('web')->group(base_path('routes/siswa.php'));
            Route::middleware('web')->group(base_path('routes/ponpes.php'));
            Route::middleware('web')->group(base_path('routes/bendahara.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust all proxies for Cloudflare & Railway SSL termination
        $middleware->trustProxies(at: '*');

        // Security Headers OWASP ASVS
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        // Alias middleware khusus Admin Pusat
        $middleware->alias([
            'pusat' => \App\Http\Middleware\EnsurePusatAdmin::class,
        ]);

        // Lindungi seluruh endpoint autentikasi dari CSRF, kecualikan hanya route API stateless
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['password_sekarang']);
        // Jika terjadi error 419 (Page Expired / Token Mismatch), otomatis arahkan kembali ke login dengan pesan ramah
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                $login = match (true) {
                    $request->is('ponpes', 'ponpes/*') => '/ponpes/login',
                    $request->is('bendahara', 'bendahara/*') => '/bendahara/login',
                    default => '/login',
                };
                return redirect($login)->with('error', 'Sesi Anda telah kedaluwarsa. Silakan masuk kembali.');
            }
        });
    })->create();
