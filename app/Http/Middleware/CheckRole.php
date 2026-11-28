<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Tangani request yang masuk untuk validasi hak akses role pengguna.
     * Mendukung multi-role seperti 'role:admin,owner'.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Kumpulkan semua role yang diizinkan (mendukung pemisah koma atau parameter jamak)
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $r) {
                $r = trim($r);
                if (!empty($r)) {
                    $allowedRoles[] = $r;
                }
            }
        }

        // Pengguna harus memiliki salah satu role yang diizinkan dalam daftar hak akses
        if (empty($allowedRoles) || in_array($request->user()->role, $allowedRoles)) {
            return $next($request);
        }

        abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengakses area khusus Pemilik Toko ini.');
    }
}
