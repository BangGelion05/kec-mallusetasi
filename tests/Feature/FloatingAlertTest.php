<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class FloatingAlertTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'nama_kantor' => 'Kantor Kecamatan Mallusetasi',
            'alamat_kantor' => 'Palanro, Mallusetasi, Barru',
            'camat_name' => 'H. Syamsir, S.Sos., M.Si.',
            'camat_nip' => '19720512 199803 1 005',
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
        ]);

        Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5400,
            'head_name' => 'Muhammad Rusli, S.Sos',
        ]);
    }

    public function test_public_layout_includes_floating_alert_system(): void
    {
        $response = $this->get(route('home'));
        $response->assertOk();

        // Verifikasi ID container floating alert
        $response->assertSee('id="floating-alert-container"', false);

        // Verifikasi helper global JavaScript
        $response->assertSee('window.showFloatingAlert', false);
        $response->assertSee('window.toast', false);
    }

    public function test_floating_alert_activates_with_success_session_flash(): void
    {
        $response = $this->withSession(['success' => 'Pesan aspirasi Anda telah terkirim!'])
            ->get(route('home'));

        $response->assertOk();
        $response->assertSee('Pesan aspirasi Anda telah terkirim!');
        $response->assertSee('Berhasil Disimpan');
        $response->assertSee('add(\'success\'', false);
    }

    public function test_floating_alert_activates_with_error_session_flash(): void
    {
        $response = $this->withSession(['error' => 'Gagal menghubungkan ke server email.'])
            ->get(route('home'));

        $response->assertOk();
        $response->assertSee('Gagal menghubungkan ke server email.');
        $response->assertSee('Terjadi Kesalahan');
        $response->assertSee('add(\'error\'', false);
    }

    public function test_floating_alert_blade_component_renders_standalone(): void
    {
        $rendered = Blade::render('<x-floating-alert />');

        $this->assertStringContainsString('id="floating-alert-container"', $rendered);
        $this->assertStringContainsString('window.showFloatingAlert', $rendered);
        $this->assertStringContainsString('window.toast', $rendered);
    }
}
