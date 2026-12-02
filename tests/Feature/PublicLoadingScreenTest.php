<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PublicLoadingScreenTest extends TestCase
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

    public function test_public_layout_renders_reusable_fullscreen_loading_screen(): void
    {
        $response = $this->get(route('home'));
        $response->assertOk();

        // Verifikasi ID container loading screen & preloader awal
        $response->assertSee('id="public-loading-screen"', false);
        $response->assertSee('id="public-initial-preloader"', false);

        // Verifikasi event Alpine & window helpers
        $response->assertSee('show-public-loading', false);
        $response->assertSee('hide-public-loading', false);
        $response->assertSee('window.showPublicLoading', false);
        $response->assertSee('window.hidePublicLoading', false);
        $response->assertSee('window.showLoadingScreen', false);
        $response->assertSee('window.dismissPublicPreloader', false);

        // Verifikasi elemen teks & identitas visual
        $response->assertSee('Memuat Portal Kecamatan Mallusetasi....');
        $response->assertSee('PORTAL KECAMATAN MALLUSETASI');
        $response->assertSee('Pelayanan Publik Cepat, Aman &amp; Terintegrasi', false);
    }

    public function test_public_services_page_includes_loading_screen_and_form_attributes(): void
    {
        $response = $this->get(route('services.index'));
        $response->assertOk();

        $response->assertSee('id="public-loading-screen"', false);
        $response->assertSee('data-loading', false);
        $response->assertSee('data-loading-title="Mengirim Permohonan Surat..."', false);
    }

    public function test_public_complaints_page_includes_loading_screen_and_form_attributes(): void
    {
        $response = $this->get(route('complaints.index'));
        $response->assertOk();

        $response->assertSee('id="public-loading-screen"', false);
        $response->assertSee('data-loading', false);
        $response->assertSee('data-loading-title="Mengirim Pengaduan Aspirasi..."', false);
    }

    public function test_loading_screen_blade_component_renders_standalone(): void
    {
        $rendered = Blade::render('<x-public-loading-screen />');

        $this->assertStringContainsString('id="public-loading-screen"', $rendered);
        $this->assertStringContainsString('PORTAL KECAMATAN MALLUSETASI', $rendered);
        $this->assertStringContainsString('window.showPublicLoading', $rendered);
    }
}
