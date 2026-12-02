<?php

namespace Tests\Feature;

use App\Services\BmkgWeatherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BmkgWeatherTest extends TestCase
{
    use RefreshDatabase;

    public function test_bmkg_weather_service_returns_structured_weather_data(): void
    {
        $fakeBmkgResponse = [
            'lokasi' => [
                'desa' => 'Palanro',
                'kecamatan' => 'Mallusetasi',
                'kotkab' => 'Barru',
                'provinsi' => 'Sulawesi Selatan',
                'lat' => -4.185373,
                'lon' => 119.64151,
                'timezone' => 'Asia/Makassar',
            ],
            'data' => [
                [
                    'cuaca' => [
                        [
                            [
                                'datetime' => '2026-11-11T03:00:00Z',
                                't' => 31,
                                'weather_desc' => 'Cerah Berawan',
                                'weather_desc_en' => 'Partly Cloudy',
                                'wd' => 'W',
                                'ws' => 3.2,
                                'hu' => 68,
                                'image' => 'https://api-apps.bmkg.go.id/storage/icon/cuaca/cerah berawan-am.svg',
                                'local_datetime' => '2026-11-11 11:00:00',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        Http::fake([
            'api.bmkg.go.id/*' => Http::response($fakeBmkgResponse, 200),
        ]);

        $service = app(BmkgWeatherService::class);
        $weather = $service->getWeather('73.11.05.1001', true);

        $this->assertTrue($weather['success']);
        $this->assertEquals('BMKG', $weather['source']);
        $this->assertEquals('Palanro', $weather['location']['desa']);
        $this->assertEquals('Mallusetasi', $weather['location']['kecamatan']);
        $this->assertEquals(31, $weather['current']['temp']);
        $this->assertEquals('Cerah Berawan', $weather['current']['condition']);
        $this->assertEquals(68, $weather['current']['humidity']);
        $this->assertEquals(3.2, $weather['current']['wind']);
        $this->assertEquals('Barat', $weather['current']['wind_direction']);
        $this->assertStringContainsString('cerah%20berawan-am.svg', $weather['current']['image_url']);
    }

    public function test_api_cuaca_bmkg_endpoint_returns_json(): void
    {
        $response = $this->get(route('api.cuaca-bmkg'));

        $response->assertOk();
        $response->assertJsonStructure([
            'source',
            'source_full',
            'location' => [
                'desa',
                'kecamatan',
                'kotkab',
                'display',
            ],
            'current' => [
                'temp',
                'condition',
                'humidity',
                'wind',
            ],
        ]);
    }

    public function test_homepage_hero_displays_bmkg_weather_and_attribution(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('BMKG');
        $response->assertSee('Badan Meteorologi, Klimatologi, dan Geofisika');
        $response->assertSee('Palanro, Mallusetasi');
        $response->assertSee('Lembap:');
        $response->assertSee('Angin:');
    }
}

