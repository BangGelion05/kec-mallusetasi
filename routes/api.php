<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Autentikasi & Otorisasi JWT (RFC 7519 / www.jwt.io)
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    // 1. Endpoint Publik: Login & Register menerbitkan Token JWT
    Route::post('/auth/login', [AuthController::class, 'login'])->name('api.auth.login');
    Route::post('/auth/register', [AuthController::class, 'register'])->name('api.auth.register');

    // 2. Endpoint Terproteksi Middleware Autentikasi JWT (jwt.auth)
    Route::middleware(['jwt.auth'])->group(function () {
        // Info profil dan decoded claims token
        Route::get('/auth/me', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Token JWT berhasil divalidasi secara kriptografis.',
                'user' => $request->user(),
                'jwt_claims' => $request->attributes->get('jwt_payload'),
            ]);
        })->name('api.auth.me');

        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');

        // 3. Endpoint Terproteksi Middleware Otorisasi Role Admin (jwt.role:admin)
        Route::middleware(['jwt.role:admin'])->prefix('admin')->group(function () {
            Route::get('/status', function (Request $request) {
                return response()->json([
                    'success' => true,
                    'message' => 'Otorisasi peran Administrator berhasil diverifikasi.',
                    'admin_name' => $request->user()->nama ?: $request->user()->name,
                    'role' => $request->user()->role,
                ]);
            })->name('api.admin.status');
        });
    });
});

