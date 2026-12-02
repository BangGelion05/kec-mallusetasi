<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Profile;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileAndPublicRestrictionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'subdistrict_name' => 'Kecamatan Mallusetasi',
            'camat_name' => 'Drs. H. Andi Mappanyompa, M.Si.',
            'camat_nip' => '19720512 199803 1 005',
            'history' => 'Sejarah Kecamatan Mallusetasi',
            'vision' => 'Visi Mallusetasi Terdepan',
            'mission' => 'Misi 1. Misi 2.',
            'total_population' => 28540,
        ]);

        $this->admin = User::create([
            'nama' => 'Administrator Mallusetasi',
            'name' => 'admin_mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'alamat_email' => 'admin@mallusetasi.go.id',
            'no_wa' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
    }

    protected function actingAdmin()
    {
        return $this->withCookie('jwt_token', $this->adminJwt)
            ->actingAs($this->admin);
    }

    public function test_admin_layout_shows_profil_admin_dropdown_and_removes_portal_warga_link(): void
    {
        $response = $this->actingAdmin()->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Harus ada menu Profil Admin dan linknya
        $response->assertSee('Profil Admin');
        $response->assertSee(route('admin.account.profile'));

        // Tidak boleh ada opsi Buka Portal Warga yang mendorong admin membuka portal publik
        $response->assertDontSee('Buka Portal Warga');
    }

    public function test_admin_can_view_admin_profile_page(): void
    {
        $response = $this->actingAdmin()->get(route('admin.account.profile'));
        $response->assertStatus(200);

        $response->assertSee('Profil Administrator');
        $response->assertSee('Data Informasi Administrator');
        $response->assertSee('Pengaturan Kata Sandi');
        $response->assertSee('Administrator Mallusetasi');
        $response->assertSee('admin@mallusetasi.go.id');
        $response->assertSee('081234567890');
    }

    public function test_admin_can_update_profile_data_and_avatar(): void
    {
        Storage::fake('public');

        $fakeAvatar = UploadedFile::fake()->image('admin_photo.jpg', 400, 400);

        $response = $this->actingAdmin()->put(route('admin.account.profile.update'), [
            'nama' => 'Admin Utama Mallusetasi',
            'username' => 'admin_super',
            'email' => 'superadmin@mallusetasi.go.id',
            'no_wa' => '089988776655',
            'avatar' => $fakeAvatar,
        ]);

        $response->assertRedirect(route('admin.account.profile'));
        $response->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertEquals('Admin Utama Mallusetasi', $this->admin->nama);
        $this->assertEquals('admin_super', $this->admin->name);
        $this->assertEquals('superadmin@mallusetasi.go.id', $this->admin->email);
        $this->assertEquals('089988776655', $this->admin->no_wa);
        $this->assertNotNull($this->admin->avatar);

        // Verifikasi file disimpan di storage
        $storedPath = str_replace('/storage/', '', $this->admin->avatar);
        Storage::disk('public')->assertExists($storedPath);

        // Verifikasi log aktivitas tercatat
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id_user,
            'module' => 'Admin',
            'action' => 'Update Profil Admin',
        ]);
    }

    public function test_admin_can_update_password(): void
    {
        $response = $this->actingAdmin()->put(route('admin.account.profile.password'), [
            'current_password' => 'password123',
            'password' => 'SandiBaruKeren2026!',
            'password_confirmation' => 'SandiBaruKeren2026!',
        ]);

        $response->assertRedirect(route('admin.account.profile'));
        $response->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertTrue(Hash::check('SandiBaruKeren2026!', $this->admin->password));

        // Verifikasi log aktivitas
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id_user,
            'module' => 'Admin',
            'action' => 'Ganti Kata Sandi Admin',
        ]);
    }

    public function test_admin_cannot_update_password_with_incorrect_current_password(): void
    {
        $response = $this->actingAdmin()->put(route('admin.account.profile.password'), [
            'current_password' => 'password_salah_total',
            'password' => 'SandiBaruKeren2026!',
            'password_confirmation' => 'SandiBaruKeren2026!',
        ]);

        $response->assertSessionHasErrors('current_password');

        $this->admin->refresh();
        $this->assertTrue(Hash::check('password123', $this->admin->password));
    }

    public function test_authenticated_admin_is_prevented_from_accessing_public_website(): void
    {
        // 1. Beranda Publik
        $responseHome = $this->actingAdmin()->get(route('home'));
        $responseHome->assertRedirect(route('admin.dashboard'));
        $responseHome->assertSessionHas('warning');

        // 2. Profil Kecamatan Publik
        $responseProfile = $this->actingAdmin()->get(route('profile'));
        $responseProfile->assertRedirect(route('admin.dashboard'));
        $responseProfile->assertSessionHas('warning');

        // 3. Berita Publik
        $responseNews = $this->actingAdmin()->get(route('news.index'));
        $responseNews->assertRedirect(route('admin.dashboard'));
        $responseNews->assertSessionHas('warning');

        // 4. Layanan Persuratan Warga
        $responseServices = $this->actingAdmin()->get(route('services.index'));
        $responseServices->assertRedirect(route('admin.dashboard'));
        $responseServices->assertSessionHas('warning');

        // 5. Pengaduan Masyarakat
        $responseComplaints = $this->actingAdmin()->get(route('complaints.index'));
        $responseComplaints->assertRedirect(route('admin.dashboard'));
        $responseComplaints->assertSessionHas('warning');

        // 6. Gerbang Desa & Kelurahan
        $responseVillages = $this->actingAdmin()->get(route('villages.index'));
        $responseVillages->assertRedirect(route('admin.dashboard'));
        $responseVillages->assertSessionHas('warning');

        // 7. Pengaturan Akun Warga
        $responseCitizenAccount = $this->actingAdmin()->get(route('account.profile'));
        $responseCitizenAccount->assertRedirect(route('admin.dashboard'));
        $responseCitizenAccount->assertSessionHas('warning');
    }

    public function test_guest_and_citizen_can_freely_access_public_website(): void
    {
        auth()->logout();

        // Guest akses home
        $guestResponse = $this->get(route('home'));
        $guestResponse->assertStatus(200);

        // Guest akses profil
        $guestProfileResponse = $this->get(route('profile'));
        $guestProfileResponse->assertStatus(200);

        // Warga biasa login akses home
        $citizen = User::create([
            'nama' => 'Warga Percobaan',
            'email' => 'warga.test@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);

        $citizenResponse = $this->actingAs($citizen)->get(route('home'));
        $citizenResponse->assertStatus(200);
    }

    public function test_public_profile_renders_luas_wilayah_solid_pie_chart_tab_and_bps_percentages(): void
    {
        auth()->logout();

        $response = $this->get(route('profile'));
        $response->assertStatus(200);
        $response->assertSee('Jumlah Penduduk');
        $response->assertSee('Perbandingan Kel dan Desa');
        $response->assertSee('Luas Wilayah');
        $response->assertSee('Bagan Lingkaran Persentase Luas Wilayah Kelurahan dan Desa');
        $response->assertSee('Diagram Lingkaran Estimasi Penduduk per Kelurahan dan Desa');
        $response->assertSee('Diagram Lingkaran Perbandingan Kelurahan dan Desa');
        $response->assertSee('Kecamatan Mallusetasi memiliki');
        $response->assertSee('initPieAnim()');
        $response->assertSee('M 180.00,180.00 L', false);

        foreach (['#2563EB', '#0891B2', '#059669', '#D97706', '#DC2626', '#7C3AED', '#EA580C', '#0D9488'] as $mapColor) {
            $response->assertSee($mapColor);
        }

        foreach (['43,75%', '17,05%', '9,42%', '9,35%', '8,49%', '6,40%', '3,47%', '2,08%'] as $pct) {
            $response->assertSee($pct);
        }
    }

    public function test_public_storage_route_serves_existing_file_and_blocks_traversal(): void
    {
        $publicDir = storage_path('app/public/test-verify');
        if (! is_dir($publicDir)) {
            mkdir($publicDir, 0755, true);
        }
        $sampleFile = $publicDir . DIRECTORY_SEPARATOR . 'sample.txt';
        file_put_contents($sampleFile, 'ok-public-storage');

        try {
            $this->get('/storage/test-verify/sample.txt')->assertStatus(200);
            $this->get('/storage/../../.env')->assertStatus(404);
            $this->get('/storage/non-existent-file-12345.png')->assertStatus(404);
        } finally {
            @unlink($sampleFile);
            @rmdir($publicDir);
        }
    }
}
