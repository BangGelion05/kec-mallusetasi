<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminSystemPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8000,
            'area_size' => 216.58,
            'camat_name' => 'H. Syamsir, S.Sos., M.Si.',
            'camat_nip' => '19720512 199803 1 005',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.test@mallusetasi.go.id',
            'nama' => 'Admin Penguji',
            'password' => Hash::make('password123'),
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
    }

    protected function actingAdmin()
    {
        return $this->withCookie('jwt_token', $this->adminJwt)
            ->actingAs($this->admin);
    }

    public function test_admin_dashboard_displays_all_sidebar_menu_summaries(): void
    {
        $response = $this->actingAdmin()->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Semua Menu Sidebar');
        $response->assertSee('Pengajuan Surat');
        $response->assertSee('Pengaduan Masyarakat');
        $response->assertSee('Data Masyarakat');
        $response->assertSee('Profil Instansi');
        $response->assertSee('Hero Slider');
        $response->assertSee('Berita & Info', false);
        $response->assertSee('Jadwal Pelayanan');
        $response->assertSee('FAQ & Informasi', false);
        $response->assertSee('Log & Pusat Aktivitas', false);
        $response->assertSee('Laporan & Statistik', false);
        $response->assertSee('Pengaturan Sistem');
    }

    public function test_admin_can_access_and_update_schedule(): void
    {
        $response = $this->actingAdmin()->get(route('admin.schedule'));
        $response->assertStatus(200);
        $response->assertSee('Jadwal Pelayanan');

        $updateResponse = $this->actingAdmin()->post(route('admin.schedule.update'), [
            'senin_kamis' => ['buka' => '08:30', 'tutup' => '16:30'],
            'jumat' => ['buka' => '08:30', 'tutup' => '15:45'],
        ]);

        $updateResponse->assertRedirect(route('admin.schedule'));
        $updateResponse->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertEquals('08:30', $profile->jadwal_pelayanan['senin_kamis']['buka']);
        $this->assertEquals('16:30', $profile->jadwal_pelayanan['senin_kamis']['tutup']);

        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Jadwal',
            'user_id' => (string) $this->admin->id_user,
        ]);
    }

    public function test_admin_can_access_faq_and_perform_crud(): void
    {
        // 1. Index FAQ
        $response = $this->actingAdmin()->get(route('admin.faq'));
        $response->assertStatus(200);
        $response->assertSee('FAQ &amp; Informasi', false);

        // 2. Tambah FAQ Baru
        $storeResponse = $this->actingAdmin()->post(route('admin.faq.store'), [
            'kategori' => 'Persuratan',
            'pertanyaan' => 'Bagaimana syarat rekomendasi nikah?',
            'jawaban' => 'Warga membawa surat pengantar kelurahan/desa dan fotokopi KTP.',
            'urutan' => 1,
            'is_aktif' => '1',
        ]);

        $storeResponse->assertRedirect(route('admin.faq'));
        $storeResponse->assertSessionHas('success');

        $faq = Faq::where('pertanyaan', 'Bagaimana syarat rekomendasi nikah?')->first();
        $this->assertNotNull($faq);
        $this->assertTrue($faq->is_aktif);

        // 3. Toggle Status Aktif FAQ
        $toggleResponse = $this->actingAdmin()->patch(route('admin.faq.toggle-active', $faq->id_faq));
        $toggleResponse->assertRedirect();
        $faq->refresh();
        $this->assertFalse($faq->is_aktif);

        // 4. Update FAQ
        $updateResponse = $this->actingAdmin()->put(route('admin.faq.update', $faq->id_faq), [
            'kategori' => 'TTE Elektronik',
            'pertanyaan' => 'Bagaimana validasi TTE Camat?',
            'jawaban' => 'Scan QR Code pada dokumen surat resmi.',
            'urutan' => 2,
            'is_aktif' => '1',
        ]);
        $updateResponse->assertRedirect(route('admin.faq'));
        $faq->refresh();
        $this->assertEquals('TTE Elektronik', $faq->kategori);
        $this->assertEquals('Bagaimana validasi TTE Camat?', $faq->pertanyaan);

        // 5. Hapus FAQ
        $deleteResponse = $this->actingAdmin()->delete(route('admin.faq.destroy', $faq->id_faq));
        $deleteResponse->assertRedirect(route('admin.faq'));
        $this->assertNull(Faq::where('id_faq', $faq->id_faq)->first());
    }

    public function test_admin_can_access_reports_and_export_csv(): void
    {
        $response = $this->actingAdmin()->get(route('admin.reports'));
        $response->assertStatus(200);
        $response->assertSee('Laporan &amp; Statistik', false);

        $exportResponse = $this->actingAdmin()->get(route('admin.reports.export'));
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('laporan-kinerja-mallusetasi', $exportResponse->headers->get('Content-Disposition'));
    }

    public function test_admin_can_access_activity_logs_and_export_csv(): void
    {
        // Record test log
        ActivityLog::record('Pengujian', 'Uji Coba Sistem', 'Melakukan pengujian fitur audit log', 'Sukses', $this->admin);

        $response = $this->actingAdmin()->get(route('admin.logs'));
        $response->assertStatus(200);
        $response->assertSee('Log Aktivitas');
        $response->assertSee('Uji Coba Sistem');

        $exportResponse = $this->actingAdmin()->get(route('admin.logs.export'));
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('audit-log-mallusetasi', $exportResponse->headers->get('Content-Disposition'));
    }

    public function test_admin_can_access_settings_and_update_configuration(): void
    {
        $response = $this->actingAdmin()->get(route('admin.settings'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem');

        $updateResponse = $this->actingAdmin()->post(route('admin.settings.update'), [
            'app_name' => 'Portal Layanan Terpadu Mallusetasi Berkah',
            'contact_email' => 'admin@mallusetasi.go.id',
            'operating_hours' => 'Senin - Jumat: 08.00 - 16.00 WITA',
            'sla_hours' => '12 Jam Kerja',
            'maintenance_mode' => '1',
            'bsre_api_url' => 'https://esign-api.barrukab.go.id/v1/sign/pdf',
            'bsre_cert_id' => 'CERT-MALLU-2026',
            'qr_layout' => 'qr_text',
            'tte_signature_image' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            'whatsapp_sender' => '+62 821-9988-7700',
            'whatsapp_token' => 'sAuhwd45Gjt7nD3M8qb9',
            'whatsapp_template' => 'Pesan pengujian notifikasi: {nomor_surat}',
            'session_lifetime' => 90,
            'max_login_attempts' => 3,
        ]);

        $updateResponse->assertRedirect(route('admin.settings'));
        $updateResponse->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertEquals('Portal Layanan Terpadu Mallusetasi Berkah', $profile->settings['app_name']);
        $this->assertEquals('admin@mallusetasi.go.id', $profile->settings['contact_email']);
        $this->assertEquals(90, $profile->settings['session_lifetime']);
        $this->assertTrue($profile->settings['maintenance_mode']);
        $this->assertStringStartsWith('data:image/png;base64', $profile->tte_signature_image);
    }

    public function test_admin_can_update_tte_settings_with_signature_pad_and_stay_on_tab(): void
    {
        // Simulasi data base64 canvas tanda tangan resolusi tinggi yang sangat panjang (> 30.000 karakter)
        $longBase64Signature = 'data:image/png;base64,' . str_repeat('iVBORw0KGgoAAAANSUhEUgAA', 1500);

        $updateResponse = $this->actingAdmin()->post(route('admin.settings.update'), [
            'active_tab' => 'tte',
            'app_name' => 'Portal Kecamatan Mallusetasi',
            'contact_email' => 'pelayanan@mallusetasi.go.id',
            'operating_hours' => 'Senin - Jumat: 08.00 - 15.30 WITA',
            'sla_hours' => '24 Jam Kerja',
            'bsre_api_url' => 'https://esign-api.barrukab.go.id/v1/sign/pdf',
            'bsre_cert_id' => 'CERT-MALLU-2026-092',
            'qr_layout' => 'qr_text',
            'tte_signature_image' => $longBase64Signature,
            'whatsapp_sender' => '+62 821-9988-7700',
            'whatsapp_token' => 'sAuhwd45Gjt7nD3M8qb9',
            'whatsapp_template' => 'Pesan pengujian: {link_unduh}',
            'session_lifetime' => 60,
            'max_login_attempts' => 5,
        ]);

        $updateResponse->assertRedirect(route('admin.settings', ['tab' => 'tte']));
        $updateResponse->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertEquals('https://esign-api.barrukab.go.id/v1/sign/pdf', $profile->settings['bsre_api_url']);
        $this->assertEquals('CERT-MALLU-2026-092', $profile->settings['bsre_cert_id']);
        $this->assertEquals('qr_text', $profile->settings['qr_layout']);
        $this->assertEquals($longBase64Signature, $profile->tte_signature_image);

        // Uji juga pengosongan tanda tangan (clear signature)
        $clearResponse = $this->actingAdmin()->post(route('admin.settings.update'), [
            'active_tab' => 'tte',
            'app_name' => 'Portal Kecamatan Mallusetasi',
            'contact_email' => 'pelayanan@mallusetasi.go.id',
            'operating_hours' => 'Senin - Jumat: 08.00 - 15.30 WITA',
            'sla_hours' => '24 Jam Kerja',
            'bsre_api_url' => 'https://esign-api.barrukab.go.id/v1/sign/pdf',
            'bsre_cert_id' => 'CERT-MALLU-2026-092',
            'qr_layout' => 'qr_text',
            'tte_signature_image' => '',
            'whatsapp_sender' => '+62 821-9988-7700',
            'whatsapp_token' => 'sAuhwd45Gjt7nD3M8qb9',
            'whatsapp_template' => 'Pesan pengujian: {link_unduh}',
            'session_lifetime' => 60,
            'max_login_attempts' => 5,
        ]);

        $clearResponse->assertRedirect(route('admin.settings', ['tab' => 'tte']));
        $profile->refresh();
        $this->assertNull($profile->tte_signature_image);
    }

    public function test_admin_can_update_hero_banner_rotation_speed_and_public_home_reflects_it(): void
    {
        $response = $this->actingAdmin()->get(route('admin.hero.index'));
        $response->assertStatus(200);
        $response->assertSee('Durasi Pergantian Slide Otomatis');
        $response->assertSee('Auto Play (6 Detik)');

        // Update rotation speed ke 8 detik
        $updateResponse = $this->actingAdmin()->post(route('admin.hero.update'), [
            'hero_rotation_speed' => 8,
            'slides' => [
                [
                    'title' => 'Slide Uji 1',
                    'kicker' => 'KICKER 1',
                    'icon' => 'fa-landmark',
                    'badge' => 'Badge 1',
                    'desc' => 'Deskripsi Slide 1',
                    'btnPrimaryText' => 'Lihat Layanan',
                    'btnPrimaryUrl' => '/layanan',
                    'btnSecondaryText' => 'Profil',
                    'btnSecondaryUrl' => '/profil',
                ],
                [
                    'title' => 'Slide Uji 2',
                    'kicker' => 'KICKER 2',
                    'icon' => 'fa-users',
                    'badge' => 'Badge 2',
                    'desc' => 'Deskripsi Slide 2',
                    'btnPrimaryText' => 'Kontak',
                    'btnPrimaryUrl' => '/kontak',
                    'btnSecondaryText' => 'Lacak',
                    'btnSecondaryUrl' => '/lacak',
                ],
            ],
        ]);

        $updateResponse->assertRedirect(route('admin.hero.index'));
        $updateResponse->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertEquals(8, $profile->hero_rotation_speed);

        // Pastikan di halaman hero index admin menampilkan "Auto Play (8 Detik)"
        $heroIndexResponse = $this->actingAdmin()->get(route('admin.hero.index'));
        $heroIndexResponse->assertStatus(200);
        $heroIndexResponse->assertSee('Auto Play (8 Detik)');

        // Pastikan halaman public home menerima intervalMs: 8000
        auth()->logout();
        $this->defaultCookies = [];
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('intervalMs: 8000', false);
    }

    public function test_admin_can_configure_smtp_app_password_and_send_test_email(): void
    {
        $updateResponse = $this->actingAdmin()->post(route('admin.settings.update'), [
            'active_tab' => 'notification',
            'app_name' => 'Portal Kecamatan Mallusetasi',
            'contact_email' => 'kecmaltas@gmail.com',
            'operating_hours' => 'Senin - Jumat: 08.00 - 15.30 WITA',
            'sla_hours' => '24 Jam Kerja',
            'bsre_api_url' => 'https://esign-api.barrukab.go.id/v1/sign/pdf',
            'bsre_cert_id' => 'CERT-MALLU-2026-092',
            'qr_layout' => 'qr_text',
            'whatsapp_sender' => '+62 821-9988-7700',
            'whatsapp_token' => 'sAuhwd45Gjt7nD3M8qb9',
            'whatsapp_template' => 'Pesan uji: {nomor_surat}',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 465,
            'smtp_username' => 'kecmaltas@gmail.com',
            'smtp_app_password' => 'abcd efgh ijkl mnop',
            'session_lifetime' => 60,
            'max_login_attempts' => 5,
        ]);

        $updateResponse->assertRedirect(route('admin.settings', ['tab' => 'notification']));
        $updateResponse->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertArrayNotHasKey('smtp_app_password', $profile->settings);
        $this->assertNotEmpty($profile->settings['smtp_app_password_enc']);
        $this->assertEquals('abcdefghijklmnop', Crypt::decryptString($profile->settings['smtp_app_password_enc']));

        app(\App\Services\MailConfigService::class)->applyDynamicSmtpConfig($profile, true);
        $this->assertEquals('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertEquals('abcdefghijklmnop', config('mail.mailers.smtp.password'));

        Mail::fake();
        config(['mail.default' => 'array']);
        $testMailResponse = $this->actingAdmin()->post(route('admin.settings.test-email'));
        $testMailResponse->assertRedirect(route('admin.settings', ['tab' => 'notification']));
        $testMailResponse->assertSessionHas('success');
    }
}
