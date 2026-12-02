<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceScheduleLiveStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'history' => 'Sejarah Kecamatan Mallusetasi',
            'vision' => 'Visi Kecamatan Mallusetasi',
            'mission' => 'Misi Kecamatan Mallusetasi',
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8000,
            'area_size' => 216.58,
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '197205121998031005',
            'service_schedule' => [
                'senin_kamis' => ['buka' => '08:00', 'tutup' => '16:00'],
                'jumat' => ['buka' => '08:00', 'tutup' => '15:30'],
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow(); // Reset Carbon mock
        parent::tearDown();
    }

    private function actingAdmin(): self
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        return $this->actingAs($admin);
    }

    public function test_service_is_open_during_weekday_work_hours(): void
    {
        $profile = Profile::first();

        // Senin pukul 09:30 WITA (Jam Kerja)
        $status = $profile->checkServiceStatus('2026-11-09 09:30:00');

        $this->assertTrue($status['is_open']);
        $this->assertEquals('Pelayanan Buka', $status['status_label']);
        $this->assertStringContainsString('Buka s/d 16:00 WITA', $status['status_detail']);
    }

    public function test_service_is_closed_before_opening_hours(): void
    {
        $profile = Profile::first();

        // Senin pukul 06:45 WITA (Pagi Sebelum Buka)
        $status = $profile->checkServiceStatus('2026-11-09 06:45:00');

        $this->assertFalse($status['is_open']);
        $this->assertEquals('Pelayanan Tutup', $status['status_label']);
        $this->assertStringContainsString('Buka hari ini pukul 08:00 WITA', $status['status_detail']);
    }

    public function test_service_is_closed_after_work_hours_on_monday(): void
    {
        $profile = Profile::first();

        // Senin pukul 17:15 WITA (Sore Setelah Tutup)
        $status = $profile->checkServiceStatus('2026-11-09 17:15:00');

        $this->assertFalse($status['is_open']);
        $this->assertEquals('Pelayanan Tutup', $status['status_label']);
        $this->assertStringContainsString('Buka besok pukul 08:00 WITA', $status['status_detail']);
    }

    public function test_service_is_open_during_friday_hours(): void
    {
        $profile = Profile::first();

        // Jumat pukul 14:00 WITA (Sebelum 15:30)
        $status = $profile->checkServiceStatus('2026-11-13 14:00:00');

        $this->assertTrue($status['is_open']);
        $this->assertEquals('Pelayanan Buka', $status['status_label']);
        $this->assertStringContainsString('Buka s/d 15:30 WITA', $status['status_detail']);
    }

    public function test_service_is_closed_after_friday_and_notes_monday(): void
    {
        $profile = Profile::first();

        // Jumat pukul 16:00 WITA (Setelah 15:30)
        $status = $profile->checkServiceStatus('2026-11-13 16:00:00');

        $this->assertFalse($status['is_open']);
        $this->assertEquals('Pelayanan Tutup', $status['status_label']);
        $this->assertStringContainsString('Buka kembali Senin pukul 08:00 WITA', $status['status_detail']);
    }

    public function test_service_is_closed_on_weekend(): void
    {
        $profile = Profile::first();

        // Sabtu pukul 11:00 WITA
        $statusSabtu = $profile->checkServiceStatus('2026-11-14 11:00:00');
        $this->assertFalse($statusSabtu['is_open']);
        $this->assertStringContainsString('Libur Akhir Pekan', $statusSabtu['status_detail']);

        // Minggu pukul 14:00 WITA
        $statusMinggu = $profile->checkServiceStatus('2026-11-15 14:00:00');
        $this->assertFalse($statusMinggu['is_open']);
        $this->assertStringContainsString('Libur Akhir Pekan', $statusMinggu['status_detail']);
    }

    public function test_homepage_reflects_open_and_closed_status_dynamically(): void
    {
        // 1. Uji kondisi Buka (Senin 10:00 WITA)
        Carbon::setTestNow(Carbon::parse('2026-11-09 10:00:00', 'Asia/Makassar'));
        $openResponse = $this->get('/');
        $openResponse->assertStatus(200);
        $openResponse->assertSee('JAM LAYANAN');
        $openResponse->assertSee('Pelayanan Buka');
        $openResponse->assertSee('08:00 – 16:00');
        $openResponse->assertSee('WITA');

        // 2. Uji kondisi Tutup di malam hari (Senin 22:00 WITA)
        Carbon::setTestNow(Carbon::parse('2026-11-09 22:00:00', 'Asia/Makassar'));
        $closedResponse = $this->get('/');
        $closedResponse->assertStatus(200);
        $closedResponse->assertSee('JAM LAYANAN');
        $closedResponse->assertSee('Pelayanan Tutup');
        $closedResponse->assertSee('Buka besok pukul 08:00 WITA');
    }

    public function test_admin_dashboard_and_schedule_page_display_live_status(): void
    {
        // Simulasikan jam buka (Senin 11:00 WITA)
        Carbon::setTestNow(Carbon::parse('2026-11-09 11:00:00', 'Asia/Makassar'));

        $dashboardResponse = $this->actingAdmin()->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Jadwal Pelayanan');
        $dashboardResponse->assertSee('Buka Pelayanan Tatap Muka');

        $scheduleResponse = $this->actingAdmin()->get(route('admin.schedule'));
        $scheduleResponse->assertStatus(200);
        $scheduleResponse->assertSee('Buka Pelayanan');
        $scheduleResponse->assertSee('WITA (Asia/Makassar)');
    }

    public function test_custom_schedule_update_immediately_changes_live_status(): void
    {
        // Admin update jadwal baru: Senin-Kamis buka 09:00 tutup 14:00
        $this->actingAdmin()->post(route('admin.schedule.update'), [
            'senin_kamis' => ['buka' => '09:00', 'tutup' => '14:00'],
            'jumat' => ['buka' => '08:30', 'tutup' => '11:30'],
        ])->assertRedirect(route('admin.schedule'));

        $profile = Profile::first();

        // Di jam 14:30 WITA pada hari Senin -> Sebelumnya tutup jam 16:00, sekarang harus TUTUP karena jadwal baru jam 14:00
        $statusSeninSiang = $profile->checkServiceStatus('2026-11-09 14:30:00');
        $this->assertFalse($statusSeninSiang['is_open']);
        $this->assertEquals('Pelayanan Tutup', $statusSeninSiang['status_label']);
        $this->assertStringContainsString('Buka besok pukul 09:00 WITA', $statusSeninSiang['status_detail']);

        // Di jam 10:00 WITA pada hari Senin -> Masih BUKA
        $statusSeninPagi = $profile->checkServiceStatus('2026-11-09 10:00:00');
        $this->assertTrue($statusSeninPagi['is_open']);
        $this->assertEquals('Pelayanan Buka', $statusSeninPagi['status_label']);
        $this->assertStringContainsString('Buka s/d 14:00 WITA', $statusSeninPagi['status_detail']);
    }
}
