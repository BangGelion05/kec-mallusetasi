<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ResponsiveHeroBackgroundTest extends TestCase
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
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '197508121998031005',
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => "1. Misi 1\n2. Misi 2",
        ]);
    }

    protected function tearDown(): void
    {
        // Bersihkan file unggahan hero uji jika ada
        $uploadDir = public_path('uploads/hero');
        if (File::isDirectory($uploadDir)) {
            $files = File::files($uploadDir);
            foreach ($files as $file) {
                if (str_contains($file->getFilename(), 'hero_test_')) {
                    File::delete($file->getPathname());
                }
            }
        }

        parent::tearDown();
    }

    public function test_admin_can_upload_desktop_and_mobile_hero_background_images(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $fakeDesktop = UploadedFile::fake()->image('desktop_banner.jpg', 1920, 1080);
        $fakeMobile = UploadedFile::fake()->image('mobile_banner.jpg', 1080, 1920);

        $response = $this->actingAs($admin)->post('/admin/hero', [
            'slides' => [
                [
                    'image_file' => $fakeDesktop,
                    'image_mobile_file' => $fakeMobile,
                    'kicker' => 'INOVASI DIGITAL MALLUSETASI',
                    'icon' => 'fa-laptop-code',
                    'badge' => 'Gerbang Digital Barru',
                    'title' => 'Layanan Publik Terpadu Berbasis Digital',
                    'desc' => 'Kemudahan akses layanan bagi seluruh masyarakat Kecamatan Mallusetasi.',
                    'btnPrimaryText' => 'Buka Layanan →',
                    'btnPrimaryUrl' => '/layanan',
                    'btnSecondaryText' => 'Profil Wilayah',
                    'btnSecondaryUrl' => '/profil',
                ],
            ],
        ]);

        $response->assertRedirect('/admin/hero');
        $response->assertSessionHas('success');

        $profile = Profile::first();
        $this->assertNotNull($profile->hero_slides);
        $this->assertCount(1, $profile->hero_slides);

        $slide = $profile->hero_slides[0];
        $this->assertStringStartsWith('uploads/hero/hero_', $slide['image']);
        $this->assertStringStartsWith('uploads/hero/hero_mobile_', $slide['image_mobile']);

        // Verifikasi accessor hero_slides_data
        $slidesData = $profile->hero_slides_data;
        $this->assertArrayHasKey('image_url', $slidesData[0]);
        $this->assertArrayHasKey('image_mobile_url', $slidesData[0]);
        $this->assertStringContainsString('uploads/hero/hero_', $slidesData[0]['image_url']);
        $this->assertStringContainsString('uploads/hero/hero_mobile_', $slidesData[0]['image_mobile_url']);
    }

    public function test_mobile_image_falls_back_to_desktop_image_if_not_provided(): void
    {
        $profile = Profile::first();
        $profile->hero_slides = [
            [
                'image' => 'images/hero/kantor-camat.jpg',
                'kicker' => 'KECAMATAN MALLUSETASI',
                'title' => 'Membangun Mallusetasi',
            ],
        ];
        $profile->save();

        $slidesData = $profile->hero_slides_data;
        $this->assertEquals($slidesData[0]['image_url'], $slidesData[0]['image_mobile_url']);
    }

    public function test_public_home_renders_responsive_desktop_and_mobile_background_containers(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Pastikan kontainer background khusus desktop dan mobile keduanya dirender
        $response->assertSee('hidden md:block absolute inset-0', false);
        $response->assertSee('block md:hidden absolute inset-0', false);
        $response->assertSee("slide.image_url || slide.image", false);
        $response->assertSee("slide.image_mobile_url || slide.image_url || slide.image", false);
    }

    public function test_admin_hero_slide_card_supports_long_title_consistent_ratio_and_bottom_actions(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $longTitle = 'Pelayanan Publik Terpadu Kecamatan Mallusetasi Kabupaten Barru yang Cepat Transparan Akuntabel dan Responsif untuk Seluruh Masyarakat Pesisir dan Pegunungan';
        $profile = Profile::first();
        $profile->hero_slides = [
            [
                'image' => 'images/hero/kantor-camat.jpg',
                'kicker' => 'INOVASI PELAYANAN DIGITAL KECAMATAN MALLUSETASI',
                'badge' => 'Gerbang Utara Kabupaten Barru',
                'title' => $longTitle,
                'desc' => 'Deskripsi panjang untuk menguji pembungkusan teks pada kartu slide mobile.',
                'btnPrimaryText' => 'Ajukan Surat',
                'btnPrimaryUrl' => '/layanan',
                'btnSecondaryText' => 'Profil',
                'btnSecondaryUrl' => '/profil',
            ],
        ];
        $profile->save();

        $response = $this->actingAs($admin)->get(route('admin.hero.index'));

        $response->assertStatus(200);
        $response->assertSee('aspect-video', false);
        $response->assertSee('break-words', false);
        $response->assertSee('min-h-[42px]', false);
        $response->assertSee('Hapus Slide');
        $response->assertSee($longTitle);
    }
}
