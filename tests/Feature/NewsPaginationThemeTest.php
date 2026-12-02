<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPaginationThemeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_news_page_renders_themed_pagination_when_multiple_pages_exist(): void
    {
        // Buat 10 berita yang dipublikasikan (paginate per 6)
        for ($i = 1; $i <= 10; $i++) {
            Post::create([
                'title' => "Berita Pengujian Kecamatan Ke-{$i}",
                'slug' => "berita-pengujian-kecamatan-ke-{$i}",
                'category' => 'Pemerintahan',
                'content' => "Isi lengkap berita pengujian ke-{$i} untuk memastikan pagination portal kecamatan berjalan mulus.",
                'summary' => "Ringkasan pengujian ke-{$i}",
                'is_published' => true,
                'published_at' => now()->subMinutes($i),
                'author_id' => $this->admin->id,
            ]);
        }

        $response = $this->get(route('news.index'));
        $response->assertOk();

        // Verifikasi navigasi pagination sesuai tema proyek
        $response->assertSee('aria-label="Navigasi Halaman"', false);
        $response->assertSee('Menampilkan <span class="font-bold text-slate-800">1</span> &ndash; <span class="font-bold text-slate-800">6</span> dari <span class="font-bold text-slate-900">10</span> data', false);
        
        // Memastikan warna aktif tema biru (bg-blue-600) bukan dark mode default Laravel (dark:bg-gray-700)
        $response->assertSee('bg-blue-600 text-white font-extrabold', false);
        $response->assertSee('fa-chevron-right', false);
        $response->assertSee('fa-chevron-left', false);

        // Uji halaman kedua
        $page2Response = $this->get(route('news.index', ['page' => 2]));
        $page2Response->assertOk();
        $page2Response->assertSee('Menampilkan <span class="font-bold text-slate-800">7</span> &ndash; <span class="font-bold text-slate-800">10</span> dari <span class="font-bold text-slate-900">10</span> data', false);
    }
}
