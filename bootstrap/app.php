
<?php

use App\Http\Middleware\PastikanAkunAktif;
use App\Http\Middleware\PastikanPeran;
use App\Http\Middleware\TanpaCache;
use App\Models\LogAktivitas;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Redirect tamu yang belum login
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin', 'admin/*', 'bahan', 'bahan/*')) {
                return route('admin.masuk');
            }

            return route('masuk');
        });

        // Redirect pengguna yang sudah login
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->is('admin', 'admin/*', 'bahan', 'bahan/*')) {
                return route('admin.order.index');
            }

            return route('order.index');
        });

        // Daftar alias middleware
        $middleware->alias([
            'akun.aktif'  => PastikanAkunAktif::class,
            'peran'       => PastikanPeran::class,
            'tanpa-cache' => TanpaCache::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Catat aktivitas ketika admin mendapatkan akses 403
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 403 && $request->is('admin', 'admin/*')) {
                LogAktivitas::catat('akses.ditolak', detail: [
                    'metode' => $request->method(),
                    'url'    => $request->path(),
                ]);
            }
        });

    })->create();
