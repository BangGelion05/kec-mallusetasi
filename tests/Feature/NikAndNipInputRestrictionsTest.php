<?php

namespace Tests\Feature;

use App\Models\Masyarakat;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NikAndNipInputRestrictionsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $citizen;
    protected string $adminJwt;
    protected string $citizenJwt;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'subdistrict_name' => 'Kecamatan Mallusetasi',
            'camat_name' => 'Drs. H. Andi Mappanyompa, M.Si.',
            'camat_nip' => '198106202006041009',
            'history' => 'Sejarah Kecamatan Mallusetasi',
            'vision' => 'Visi Mallusetasi Terdepan',
            'mission' => 'Misi 1. Misi 2.',
            'total_population' => 28540,
        ]);

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5400,
            'head_name' => 'Muhammad Rusli, S.Sos',
        ]);

        $this->admin = User::create([
            'nama' => 'Administrator Mallusetasi',
            'name' => 'admin_mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->citizen = User::create([
            'nama' => 'Warga Mallusetasi',
            'name' => 'warga_mallusetasi',
            'email' => 'warga@mallusetasi.go.id',
            'no_wa' => '081234567890',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Jl. Poros Palanro No. 12',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);

        Masyarakat::create([
            'user_id' => $this->citizen->id_user,
            'nik' => '7311021234560001',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
        $this->citizenJwt = $jwtService->generateToken($this->citizen);
    }

    protected function actingAdmin()
    {
        return $this->withCookie('jwt_token', $this->adminJwt)
            ->actingAs($this->admin);
    }

    protected function actingCitizen()
    {
        return $this->withCookie('jwt_token', $this->citizenJwt)
            ->actingAs($this->citizen);
    }

    public function test_registration_page_nik_uses_number_and_16_digits_restriction(): void
    {
        auth()->logout();
        $this->defaultCookies = [];

        $response = $this->get(route('register'));
        $response->assertStatus(200);

        // Verifikasi input NIK menggunakan type="number" dan maxlength="16"
        $response->assertSee('type="number"', false);
        $response->assertSee('name="nik"', false);
        $response->assertSee('maxlength="16"', false);
        $response->assertSee('minlength="16"', false);
        $response->assertSee('slice(0, 16)', false);
    }

    public function test_admin_citizens_page_nik_inputs_use_number_and_16_digits_restriction(): void
    {
        $response = $this->actingAdmin()->get(route('admin.citizens'));
        $response->assertStatus(200);

        // Verifikasi modal tambah & edit warga NIK menggunakan type="number" dan maxlength="16"
        $response->assertSee('type="number" inputmode="numeric" name="nik" maxlength="16"', false);
        $response->assertSee('x-model="editCitizen.nik" maxlength="16"', false);
    }

    public function test_admin_letters_create_nik_inputs_use_number_and_16_digits_restriction(): void
    {
        $response = $this->actingAdmin()->get(route('admin.letters.create'));
        $response->assertStatus(200);

        $response->assertSee('type="number"', false);
        $response->assertSee('name="nik"', false);
        $response->assertSee('maxlength="16"', false);
        $response->assertSee('slice(0, 16)', false);
    }

    public function test_citizen_identity_page_nik_uses_number_and_16_digits_restriction(): void
    {
        $response = $this->actingCitizen()->get(route('account.identity'));
        $response->assertStatus(200);

        $response->assertSee('type="number"', false);
        $response->assertSee('name="nik"', false);
        $response->assertSee('maxlength="16"', false);
        $response->assertSee('minlength="16"', false);
        $response->assertSee('slice(0, 16)', false);
    }

    public function test_citizen_profile_page_nik_uses_number_and_16_digits_restriction(): void
    {
        $response = $this->actingCitizen()->get(route('account.profile'));
        $response->assertStatus(200);

        $response->assertSee('type="number"', false);
        $response->assertSee('name="nik"', false);
        $response->assertSee('maxlength="16"', false);
    }

    public function test_admin_profile_edit_camat_nip_uses_number_and_18_digits_restriction(): void
    {
        $response = $this->actingAdmin()->get(route('admin.profile.edit'));
        $response->assertStatus(200);

        // Verifikasi input NIP Camat menggunakan type="number" dan maxlength="18"
        $response->assertSee('type="number"', false);
        $response->assertSee('name="camat_nip"', false);
        $response->assertSee('maxlength="18"', false);
        $response->assertSee('minlength="18"', false);
        $response->assertSee('slice(0, 18)', false);
    }

    public function test_admin_roles_page_nip_uses_number_and_18_digits_restriction(): void
    {
        $response = $this->actingAdmin()->get(route('admin.roles'));
        $response->assertStatus(200);

        // Verifikasi input NIP staf menggunakan type="number" dan maxlength="18"
        $response->assertSee('type="number"', false);
        $response->assertSee('maxlength="18"', false);
        $response->assertSee('minlength="18"', false);
        $response->assertSee('slice(0, 18)', false);
    }
}

