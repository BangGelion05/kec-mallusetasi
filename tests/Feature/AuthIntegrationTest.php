<?php

namespace Tests\Feature;

use App\Models\Masyarakat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AuthIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_login_page_renders_with_google_button(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee(route('auth.google'));
        $response->assertSee('Lanjutkan dengan Google');
        $response->assertSee('Masuk ke Akun');
    }

    public function test_register_page_renders_with_google_button(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertSee(route('auth.google'));
        $response->assertSee('Daftar dengan Google');
        $response->assertSee('Daftar Akun');
    }

    public function test_redirect_to_google_route_works(): void
    {
        $response = $this->get(route('auth.google'));
        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', $response->headers->get('Location'));
    }

    public function test_google_callback_registers_and_authenticates_new_user(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-unique-id-12345');
        $abstractUser->shouldReceive('getName')->andReturn('Budi Santoso');
        $abstractUser->shouldReceive('getEmail')->andReturn('budi.santoso@gmail.com');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/avatar/budi.jpg');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));
        $response->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi.santoso@gmail.com',
            'google_id' => 'google-unique-id-12345',
            'role' => 'masyarakat',
        ]);

        $createdUser = User::where('email', 'budi.santoso@gmail.com')->first();
        $this->assertNotNull($createdUser->masyarakat);
    }

    public function test_google_callback_logs_in_existing_user_and_links_google_id(): void
    {
        $existing = User::create([
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);

        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-id-siti-999');
        $abstractUser->shouldReceive('getName')->andReturn('Siti Nurhaliza');
        $abstractUser->shouldReceive('getEmail')->andReturn('siti@gmail.com');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/avatar/siti.jpg');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));
        $response->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($existing);
        $existing->refresh();
        $this->assertEquals('google-id-siti-999', $existing->google_id);
    }

    public function test_manual_login_with_email_and_password(): void
    {
        $user = User::create([
            'nama' => 'Ahmad Dahlan',
            'email' => 'ahmad@mallusetasi.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'masyarakat',
        ]);

        $response = $this->post(route('login.submit'), [
            'identity' => 'ahmad@mallusetasi.go.id',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_manual_login_with_nik_and_password(): void
    {
        $user = User::create([
            'nama' => 'Hasanuddin',
            'email' => 'hasan@mallusetasi.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'masyarakat',
        ]);

        Masyarakat::create([
            'user_id' => $user->id_user,
            'nik' => '7311021234567890',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $response = $this->post(route('login.submit'), [
            'identity' => '7311021234567890',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_manual_login_with_wrong_password_fails(): void
    {
        User::create([
            'nama' => 'Hasanuddin',
            'email' => 'hasan@mallusetasi.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'masyarakat',
        ]);

        $response = $this->post(route('login.submit'), [
            'identity' => 'hasan@mallusetasi.go.id',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('identity');
        $this->assertGuest();
    }

    public function test_manual_register_creates_account_and_logs_in(): void
    {
        $response = $this->post(route('register.submit'), [
            'nama' => 'Rahmad Hidayat',
            'username' => 'rahmad_h',
            'alamat_email' => 'rahmad@mallusetasi.go.id',
            'no_wa' => '081234567890',
            'nik' => '7311029876543210',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Jl. Poros Palanro No. 99',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => 'on',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'rahmad@mallusetasi.go.id',
            'role' => 'masyarakat',
        ]);

        $this->assertDatabaseHas('masyarakat', [
            'nik' => '7311029876543210',
        ]);
    }

    public function test_user_can_logout(): void
    {
        $user = User::create([
            'nama' => 'User Test',
            'email' => 'user@mallusetasi.go.id',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));
        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}

