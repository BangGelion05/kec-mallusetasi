<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SingleAlertRenderingTest extends TestCase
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
            'camat_nip' => '198106202006041009',
            'history' => 'Sejarah Kecamatan Mallusetasi',
            'vision' => 'Visi Mallusetasi Terdepan',
            'mission' => 'Misi 1. Misi 2.',
            'total_population' => 28540,
        ]);

        $this->admin = User::create([
            'nama' => 'Administrator Mallusetasi',
            'name' => 'admin_mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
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

    public function test_admin_schedule_page_renders_only_a_single_alert(): void
    {
        // 1. Submit update jadwal
        $response = $this->actingAdmin()->post(route('admin.schedule.update'), [
            'senin_kamis' => ['buka' => '08:00', 'tutup' => '16:00'],
            'jumat' => ['buka' => '08:00', 'tutup' => '11:30'],
            'sabtu_minggu' => ['status' => 'Tutup / Libur'],
        ]);

        $response->assertRedirect(route('admin.schedule'));

        // 2. Kunjungi halaman jadwal dengan session flash success
        $pageResponse = $this->actingAdmin()->get(route('admin.schedule'));
        $pageResponse->assertStatus(200);

        // Verifikasi bahwa teks alert hanya muncul 1 KALI (tidak ganda/duplikat)
        $content = $pageResponse->getContent();
        $occurrences = substr_count($content, 'Operasi Berhasil Dijalankan');
        $this->assertEquals(1, $occurrences, 'Alert "Operasi Berhasil Dijalankan" harus muncul tepat 1 kali pada halaman Jadwal.');

        $msgOccurrences = substr_count($content, 'Jadwal pelayanan berhasil disimpan dan disinkronkan ke halaman utama website!');
        $this->assertEquals(1, $msgOccurrences, 'Pesan alert jadwal harus muncul tepat 1 kali.');
    }

    public function test_admin_faq_page_renders_only_a_single_alert(): void
    {
        $pageResponse = $this->actingAdmin()
            ->withSession(['success' => 'Data FAQ berhasil diperbarui.'])
            ->get(route('admin.faq'));

        $pageResponse->assertStatus(200);

        $content = $pageResponse->getContent();
        $occurrences = substr_count($content, 'Operasi Berhasil Dijalankan');
        $this->assertEquals(1, $occurrences, 'Alert pada halaman FAQ harus muncul tepat 1 kali.');
    }

    public function test_admin_settings_page_renders_only_a_single_alert(): void
    {
        $pageResponse = $this->actingAdmin()
            ->withSession(['success' => 'Pengaturan sistem berhasil disimpan.'])
            ->get(route('admin.settings'));

        $pageResponse->assertStatus(200);

        $content = $pageResponse->getContent();
        $occurrences = substr_count($content, 'Operasi Berhasil Dijalankan');
        $this->assertEquals(1, $occurrences, 'Alert pada halaman Pengaturan harus muncul tepat 1 kali.');
    }

    public function test_public_page_renders_only_a_single_alert(): void
    {
        auth()->logout();
        $this->defaultCookies = [];

        $pageResponse = $this->withSession(['success' => 'Pengaduan Anda berhasil dikirimkan.'])
            ->get(route('complaints.index'));

        $pageResponse->assertStatus(200);

        $content = $pageResponse->getContent();
        $msgOccurrences = substr_count($content, 'Pengaduan Anda berhasil dikirimkan.');
        $this->assertEquals(1, $msgOccurrences, 'Pesan alert pada halaman publik pengaduan harus muncul tepat 1 kali.');
    }
}

