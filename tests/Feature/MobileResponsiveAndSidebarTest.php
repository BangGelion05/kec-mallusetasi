<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileResponsiveAndSidebarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'subdistrict_name' => 'Kecamatan Mallusetasi',
            'office_name' => 'Kantor Kecamatan Mallusetasi',
            'office_address' => 'Palanro, Mallusetasi, Kab. Barru',
            'office_phone' => '(0421) 91234',
            'office_email' => 'info@mallusetasi.go.id',
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '197508121998031005',
            'history' => 'Sejarah singkat Kecamatan Mallusetasi.',
            'vision' => 'Visi Kecamatan Mallusetasi',
            'mission' => "1. Misi 1\n2. Misi 2",
        ]);
    }

    public function test_public_homepage_renders_mobile_sidebar_drawer_and_overflow_prevention(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);

        // Memastikan CSS overflow protection terpasang
        $response->assertSee('overflow-x: hidden !important', false);
        $response->assertSee('max-width: 100vw !important', false);
        $response->assertSee('ticker-wrap', false);

        // Memastikan navbar publik sticky mengikuti scroll
        $response->assertSee('sticky-navbar', false);
        $response->assertSee('sticky top-0', false);
        $response->assertSee('position: sticky !important', false);

        // Memastikan hamburger button mobile terpasang
        $response->assertSee('@click="mobileMenuOpen = true"', false);

        // Memastikan drawer off-canvas sidebar terpasang di sebelah kiri dengan Alpine.js
        $response->assertSee('<aside', false);
        $response->assertSee('x-show="mobileMenuOpen"', false);
        $response->assertSee('inset-y-0 left-0', false);
        $response->assertSee('-translate-x-full', false);
        $response->assertSee('translate-x-0', false);
        $response->assertSee('@keydown.escape.window="mobileMenuOpen = false"', false);

        // Memastikan navigasi menu utama di sidebar
        $response->assertSee('MENU UTAMA');
        $response->assertSee('Beranda');
        $response->assertSee('Profil');
        $response->assertSee('Berita');
        $response->assertSee('Surat Online');
        $response->assertSee('Pengaduan');
        $response->assertSee('Kelurahan & Desa', false);

        // Memastikan tombol autentikasi untuk tamu (guest)
        $response->assertSee('Masuk');
        $response->assertSee('Daftar Akun');
    }

    public function test_authenticated_user_sees_account_in_mobile_sidebar(): void
    {
        $user = User::factory()->create([
            'nama' => 'Ahmad Warga',
            'email' => 'ahmad@example.com',
            'role' => 'masyarakat',
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Ahmad Warga');
        $response->assertSee('Akun Saya');
        $response->assertSee('Riwayat');
        $response->assertSee('Keluar (Log Out)');
    }

    public function test_mobile_overflow_prevention_and_aos_disabling_across_public_and_auth_pages(): void
    {
        $routes = [
            route('home'),
            route('profile'),
            route('news.index'),
            route('services.index'),
            route('complaints.index'),
            route('login'),
            route('register'),
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('overflow-x: clip !important', false);
            $response->assertSee('overflow-x: hidden !important', false);
            $response->assertSee('max-width: 100% !important', false);
            $response->assertSee('transform: none !important', false);
            $response->assertSee('window.innerWidth < 1024', false);
        }
    }

    public function test_natural_word_wrap_and_no_unwanted_break_all_across_public_pages(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        // Memastikan aturan word wrapping alami terpasang di layout publik
        $response->assertSee('overflow-wrap: break-word !important', false);
        $response->assertSee('word-break: normal !important', false);
        $response->assertSee('hyphens: none !important', false);

        // Memastikan tag p tidak dipaksa break-all di level CSS global
        $response->assertDontSee('p, blockquote, .break-words, [class*="break-words"], .break-all {', false);

        // Memastikan halaman profil tidak lagi menggunakan inline atau utility break-all pada konten teks
        $profileResponse = $this->get(route('profile'));
        $profileResponse->assertStatus(200);
        $profileResponse->assertDontSee('break-words break-all', false);
        $profileResponse->assertDontSee('[overflow-wrap:anywhere]', false);
    }
}
