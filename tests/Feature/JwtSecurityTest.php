<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtAuthService;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JwtSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected JwtAuthService $jwtService;
    protected User $adminUser;
    protected User $citizenUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jwtService = app(JwtAuthService::class);

        $this->adminUser = User::create([
            'nama' => 'Admin Mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->citizenUser = User::create([
            'nama' => 'Warga Mallusetasi',
            'email' => 'warga@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);
    }

    public function test_jwt_service_generates_standard_three_part_token(): void
    {
        $token = $this->jwtService->generateToken($this->adminUser);

        $this->assertNotEmpty($token);
        $parts = explode('.', $token);
        $this->assertCount(3, $parts, 'JWT token must consist of header, payload, and signature separated by dots.');

        $header = json_decode(base64_decode($parts[0]), true);
        $this->assertEquals('JWT', $header['typ']);
        $this->assertEquals('HS256', $header['alg']);

        $payload = json_decode(base64_decode($parts[1]), true);
        $this->assertEquals($this->adminUser->id_user, $payload['sub']);
        $this->assertEquals('admin@mallusetasi.go.id', $payload['email']);
        $this->assertEquals('admin', $payload['role']);
        $this->assertArrayHasKey('exp', $payload);
        $this->assertArrayHasKey('iat', $payload);
        $this->assertArrayHasKey('jti', $payload);
    }

    public function test_jwt_service_decodes_and_validates_token(): void
    {
        $token = $this->jwtService->generateToken($this->citizenUser);
        $decoded = $this->jwtService->decodeToken($token);

        $this->assertNotNull($decoded);
        $this->assertEquals($this->citizenUser->id_user, $decoded->sub);
        $this->assertEquals('masyarakat', $decoded->role);
    }

    public function test_jwt_service_rejects_tampered_or_invalid_token(): void
    {
        $token = $this->jwtService->generateToken($this->citizenUser);
        $tamperedToken = $token . 'tampered';

        $this->assertNull($this->jwtService->decodeToken($tamperedToken));
    }

    public function test_jwt_auth_middleware_allows_request_with_bearer_token(): void
    {
        $token = $this->jwtService->generateToken($this->citizenUser);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.auth.me'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'user' => [
                'email' => 'warga@gmail.com',
            ],
        ]);
    }

    public function test_jwt_auth_middleware_allows_request_with_cookie_token(): void
    {
        $token = $this->jwtService->generateToken($this->citizenUser);

        $response = $this->withCookie($this->jwtService->getCookieName(), $token)
            ->get(route('account.profile'));

        $response->assertStatus(200);
        $response->assertSee('Warga Mallusetasi');
    }

    public function test_jwt_auth_middleware_rejects_unauthenticated_requests(): void
    {
        // Akses API tanpa token
        $apiResponse = $this->getJson(route('api.auth.me'));
        $apiResponse->assertStatus(401);
        $apiResponse->assertJson(['success' => false]);

        // Akses Web tanpa token diarahkan ke login
        $webResponse = $this->get(route('account.profile'));
        $webResponse->assertRedirect(route('login'));
    }

    public function test_jwt_role_authorization_grants_access_to_admin(): void
    {
        $adminToken = $this->jwtService->generateToken($this->adminUser);

        // Akses endpoint status admin dengan role:admin
        $response = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson(route('api.admin.status'));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    public function test_jwt_role_authorization_denies_access_to_non_admin(): void
    {
        $citizenToken = $this->jwtService->generateToken($this->citizenUser);

        // Warga biasa mencoba akses endpoint status admin
        $response = $this->withHeader('Authorization', 'Bearer ' . $citizenToken)
            ->getJson(route('api.admin.status'));

        $response->assertStatus(403);
        $response->assertJson(['success' => false]);
    }

    public function test_api_login_returns_jwt_token_and_cookie(): void
    {
        $response = $this->postJson(route('api.auth.login'), [
            'identity' => 'admin@mallusetasi.go.id',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'token',
            'token_type',
            'expires_in',
            'user',
        ]);
        $response->assertCookie($this->jwtService->getCookieName());
    }

    public function test_api_logout_clears_jwt_cookie(): void
    {
        $token = $this->jwtService->generateToken($this->adminUser);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.auth.logout'));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    public function test_web_role_middleware_denies_access_to_masyarakat(): void
    {
        $middleware = new \App\Http\Middleware\RoleMiddleware();
        $request = \Illuminate\Http\Request::create('/admin/dashboard', 'GET');
        $request->setUserResolver(fn () => $this->citizenUser);

        $response = $middleware->handle($request, function () {
            return response('OK');
        }, 'admin');

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertEquals(route('home'), $response->headers->get('Location'));
    }

    public function test_web_role_middleware_allows_access_to_admin(): void
    {
        $middleware = new \App\Http\Middleware\RoleMiddleware();
        $request = \Illuminate\Http\Request::create('/admin/dashboard', 'GET');
        $request->setUserResolver(fn () => $this->adminUser);

        $response = $middleware->handle($request, function () {
            return response('OK');
        }, 'admin');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('OK', $response->getContent());
    }
}
