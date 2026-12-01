<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeran
{
    // Dipakai setelah auth:admin
    // Contoh: peran:admin atau peran:admin,operator
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user('admin');

        // Periksa apakah user memiliki salah satu peran yang diizinkan
        if (! $user || ! $user->punyaPeran(...$peran)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
