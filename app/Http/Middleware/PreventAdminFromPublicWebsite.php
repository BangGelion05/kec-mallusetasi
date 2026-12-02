<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PreventAdminFromPublicWebsite
{
    /**
     * Mencegah akun Administrator mengakses website publik kecamatan Mallusetasi
     * dan mengalihkan langsung ke Dashboard Admin.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Administrator tidak diperkenankan mengakses portal publik warga. Silakan gunakan panel admin.',
                ], 403);
            }

            return redirect()->route('admin.dashboard')
                ->with('warning', 'Akun Administrator dikhususkan untuk pengelolaan Portal Admin dan dibatasi untuk membuka website publik kecamatan. Silakan keluar (logout) terlebih dahulu untuk menjelajah sebagai warga.');
        }

        return $next($request);
    }
}

