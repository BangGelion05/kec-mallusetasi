<?php

namespace App\Http\Middleware;

use App\Services\JwtAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Autentikasi JWT Opsional (Jika Ada Token)
 * Mengisi konteks Auth::user() untuk rute publik/web tanpa memaksa login jika anonim.
 */
class AuthenticateJwtIfPresent
{
    public function __construct(
        protected JwtAuthService $jwtService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $token = $this->jwtService->extractTokenFromRequest($request);

            if ($token) {
                $payload = $this->jwtService->decodeToken($token);

                if ($payload) {
                    $user = $this->jwtService->authenticateFromToken($token);
                    if ($user) {
                        Auth::setUser($user);
                        $request->setUserResolver(fn () => $user);
                        $request->attributes->set('jwt_payload', $payload);
                    }
                }
            }
        }

        return $next($request);
    }
}

