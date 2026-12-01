<?php

namespace App\Http\Middleware;

use App\Models\LogAktivitas;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PastikanAkunAktif
{
    // Cek status akun admin setiap request
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();

        if (! $user || ! $user->aktif) {

            // Catat jika akun dinonaktifkan saat sesi masih berjalan
            if ($user) {
                LogAktivitas::catat(
                    'admin.sesi_dihentikan',
                    pelaku: $user,
                    detail: ['alasan' => 'akun dinonaktifkan']
                );
            }

            Auth::guard('admin')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.masuk')
                ->withErrors([
                    'email' => 'Akun ini dinonaktifkan. Hubungi admin.'
                ]);
        }

        return $next($request);
    }
}
