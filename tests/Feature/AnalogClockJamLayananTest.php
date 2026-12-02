<?php

namespace Tests\Feature;

use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalogClockJamLayananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'subdistrict_name' => 'Kecamatan Mallusetasi',
            'office_name' => 'Kantor Kecamatan Mallusetasi',
            'office_address' => 'Palanro, Mallusetasi, Barru',
            'office_phone' => '0421-91234',
            'office_email' => 'info@mallusetasi.go.id',
            'camat_name' => 'H. Syamsir, S.Sos., M.Si.',
            'camat_nip' => '197508121998031005',
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => "1. Misi 1\n2. Misi 2",
            'service_schedule' => [
                'senin_kamis' => ['buka' => '08:00', 'tutup' => '16:00'],
                'jumat' => ['buka' => '08:00', 'tutup' => '15:30'],
            ],
        ]);
    }

    public function test_jam_layanan_removes_analog_clock_and_live_wita_text(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        // 1. Verifikasi bagian Jam Layanan tetap ada
        $response->assertSee('JAM LAYANAN');
        $response->assertSee('Jadwal Pelayanan Kantor Kecamatan Mallusetasi');

        // 2. Verifikasi tulisan LIVE WITA telah DIHAPUS sesuai permintaan
        $response->assertDontSee('LIVE WITA');

        // 3. Verifikasi jam analog telah DIHAPUS sesuai permintaan (tidak ada SVG dial atau jarum analog)
        $response->assertDontSee('clockDialBg');
        $response->assertDontSee('hourHandGrad');
        $response->assertDontSee('minHandGrad');
        $response->assertDontSee('hourDeg');
        $response->assertDontSee('secDeg');

        // 4. Verifikasi Tampilan Jam Digital & Tanggal Hari Ini tetap berfungsi
        $response->assertSee('digitalTime');
        $response->assertSee('digitalDate');
        $response->assertSee('WITA');

        $response->assertSee('Tutup Loket');
        $response->assertSee('Layanan Online 24 Jam');

        // 6. Verifikasi Jadwal Operasional tetap terjaga
        $response->assertSee('08:00 – 16:00');
        $response->assertSee('08:00 – 15:30');
    }

    public function test_jam_layanan_precalculates_correct_initial_digital_time_and_date(): void
    {
        // Set waktu simulasi ke 10:15:30 WITA
        Carbon::setTestNow(Carbon::parse('2026-11-09 10:15:30', 'Asia/Makassar'));

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $response->assertSee('10:15:30');
        $response->assertSee('Senin, 9 November 2026');
    }
}
