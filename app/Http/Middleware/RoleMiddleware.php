<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // 1. Pastikan pengguna sudah terautentikasi (via JWT atau Sesi)
        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Silakan masuk terlebih dahulu.',
                ], 401);
            }

            $loginRoute = $request->is('admin*') ? 'admin.login' : 'login';
            return redirect()->route($loginRoute);
        }

        // 2. Evaluasi Role Otorisasi (dari User Model dan Claim JWT jika tersedia)
        $userRole = $user->role;
        $jwtPayload = $request->attributes->get('jwt_payload');
        if ($jwtPayload && isset($jwtPayload->role)) {
            $userRole = $jwtPayload->role;
        }

        // Admin selalu memiliki hak akses luas jika termasuk dalam role atau admin super
        $hasAccess = in_array($userRole, $roles, true) || ($user->isAdmin() && in_array('admin', $roles, true));

        if (! $hasAccess) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden. Anda tidak memiliki hak akses otorisasi untuk halaman ini.',
                    'required_roles' => $roles,
                    'current_role' => $userRole,
                ], 403);
            }

            // Jika masyarakat mencoba akses panel admin, redirect ramah ke beranda
            if (in_array('admin', $roles, true) && ! $user->isAdmin()) {
                return redirect()->route('home')
                    ->with('warning', 'Akses ditolak: Halaman tersebut khusus untuk Administrator Kecamatan Mallusetasi.');
            }

            abort(403, 'Akses ditolak. Anda tidak memiliki izin sebagai ' . implode('/', $roles) . '.');
        }

        return $next($request);
    }
}

