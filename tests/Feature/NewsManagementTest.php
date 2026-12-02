<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected JwtAuthService $jwtService;
    protected User $adminUser;
    protected array $adminCookie;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jwtService = app(JwtAuthService::class);

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Operator',
            'email' => 'admin@mallusetasi.go.id',
        ]);

        $token = $this->jwtService->generateToken($this->adminUser);
        $this->adminCookie = [$this->jwtService->getCookieName() => $token];
    }

    public function test_publik_dapat_melihat_daftar_berita(): void
    {
        Post::create([
            'title' => 'Penyaluran Bantuan Pangan',
            'slug' => 'penyaluran-bantuan-pangan',
            'category' => 'Sosial',
            'ringkasan' => 'Pemerintah menyalurkan bantuan pangan bagi warga.',
            'content' => 'Rincian isi berita penyaluran bantuan pangan di aula.',
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
            'published_at' => now(),
        ]);

        $response = $this->get('/berita');

        $response->assertStatus(200);
        $response->assertSee('Penyaluran Bantuan Pangan');
        $response->assertSee('Sosial');
    }

    public function test_publik_dapat_melihat_detail_berita_lengkap_dengan_gambar_list_dan_tabel(): void
    {
        $post = Post::create([
            'title' => 'Rapat Evaluasi Triwulan Kecamatan',
            'slug' => 'rapat-evaluasi-triwulan-kecamatan',
            'category' => 'Pemerintahan',
            'ringkasan' => 'Evaluasi capaian kinerja pelayanan publik se-Kecamatan Mallusetasi.',
            'content' => 'Kegiatan rapat dipimpin langsung oleh Camat Mallusetasi bersama para lurah dan kepala desa.',
            'thumbnail' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80',
            'tanggal_kegiatan' => now()->toDateString(),
            'lokasi_kegiatan' => 'Aula Pertemuan Palanro',
            'penyelenggara' => 'Kecamatan Mallusetasi',
            'sumber' => 'Rilis Pers Resmi',
            'sorotan' => [
                'Penyelarasan target persuratan online',
                'Evaluasi posyandu terintegrasi',
                'Peningkatan koordinasi antar kepala desa',
            ],
            'rincian' => [
                ['komponen' => 'Peserta Rapat', 'keterangan' => 'Lurah dan Kepala Desa se-Kecamatan'],
                ['komponen' => 'Waktu Pelaksanaan', 'keterangan' => 'Pukul 09.00 - 12.00 WITA'],
                ['komponen' => 'Hasil Evaluasi', 'keterangan' => 'Persetujuan 5 program percepatan'],
            ],
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
            'published_at' => now(),
        ]);

        $response = $this->get('/berita/' . $post->slug);

        $response->assertStatus(200);
        $response->assertSee('Rapat Evaluasi Triwulan Kecamatan');
        $response->assertSee('Aula Pertemuan Palanro');
        $response->assertSee('RINGKASAN INFORMASI');
        $response->assertDontSee('POKOK UTAMA');
        $response->assertDontSee('DETAIL PUBLIKASI');
        $response->assertDontSee('Rincian Pelaksanaan Kegiatan');
        $response->assertDontSee('Berita dan kegiatan untuk masyarakat');
        $response->assertDontSee('Gambaran Kegiatan');
    }

    public function test_admin_dapat_membuka_halaman_tulis_berita(): void
    {
        $response = $this->withCookies($this->adminCookie)->get('/admin/news/create');

        $response->assertStatus(200);
        $response->assertSee('Tambah Artikel Berita');
        $response->assertSee('Isi Lengkap Berita');
        $response->assertSee('Pilih Banyak Foto Sekaligus');
        $response->assertDontSee('Hal yang Perlu Disorot');
        $response->assertDontSee('Rincian Pelaksanaan Kegiatan');
    }

    public function test_admin_dapat_menyimpan_berita_baru_lengkap_dengan_gambar_list_dan_tabel(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('berita-kegiatan.jpg', 600, 400);

        $postData = [
            'title' => 'Pencanangan Gerakan Tanam Pohon Pesisir Bojo',
            'category' => 'Masyarakat',
            'ringkasan' => 'Aksi penanaman mangrove di pesisir pantai desa Bojo.',
            'content' => 'Pemerintah kecamatan bersama pemuda desa menanam 1.000 bibit mangrove untuk mencegah abrasi pantai.',
            'thumbnail' => $image,
            'tanggal_kegiatan' => now()->toDateString(),
            'lokasi_kegiatan' => 'Pesisir Bojo, Kec. Mallusetasi',
            'penyelenggara' => 'Kecamatan Mallusetasi & Karang Taruna',
            'sumber' => 'Liputan Lapangan',
            'sorotan' => [
                'Penanaman 1.000 bibit mangrove',
                'Keterlibatan 50 pemuda relawan',
            ],
            'rincian' => [
                ['komponen' => 'Jumlah Bibit', 'keterangan' => '1.000 batang mangrove'],
                ['komponen' => 'Target Kawasan', 'keterangan' => 'Garis pantai sepanjang 500 meter'],
            ],
            'is_published' => '1',
        ];

        $response = $this->withCookies($this->adminCookie)->post('/admin/news', $postData);

        $response->assertRedirect('/admin/news');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'title' => 'Pencanangan Gerakan Tanam Pohon Pesisir Bojo',
            'category' => 'Masyarakat',
            'lokasi_kegiatan' => 'Pesisir Bojo, Kec. Mallusetasi',
            'is_published' => true,
        ]);

        $createdPost = Post::where('title', 'Pencanangan Gerakan Tanam Pohon Pesisir Bojo')->first();
        $this->assertNotNull($createdPost);
        $this->assertCount(2, $createdPost->sorotan);
        $this->assertEquals('Penanaman 1.000 bibit mangrove', $createdPost->sorotan[0]);
        $this->assertCount(2, $createdPost->rincian);
        $this->assertEquals('Jumlah Bibit', $createdPost->rincian[0]['komponen']);
    }

    public function test_admin_dapat_memperbarui_berita_beserta_list_dan_tabel(): void
    {
        $post = Post::create([
            'title' => 'Berita Lama',
            'slug' => 'berita-lama',
            'category' => 'Pelayanan',
            'content' => 'Konten lama',
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
        ]);

        $updateData = [
            'title' => 'Berita Telah Diperbarui',
            'category' => 'Pelayanan',
            'ringkasan' => 'Ringkasan yang diperbarui',
            'content' => 'Konten baru yang lebih mendalam.',
            'sorotan' => [
                'Poin sorotan baru 1',
                'Poin sorotan baru 2',
            ],
            'rincian' => [
                ['komponen' => 'Komponen Baru', 'keterangan' => 'Keterangan Baru'],
            ],
            'is_published' => '1',
        ];

        $response = $this->withCookies($this->adminCookie)->put('/admin/news/' . $post->id, $updateData);

        $response->assertRedirect('/admin/news');
        $response->assertSessionHas('success');

        $post->refresh();
        $this->assertEquals('Berita Telah Diperbarui', $post->title);
        $this->assertEquals('Ringkasan yang diperbarui', $post->ringkasan);
        $this->assertCount(2, $post->sorotan);
        $this->assertEquals('Poin sorotan baru 1', $post->sorotan[0]);
        $this->assertCount(1, $post->rincian);
        $this->assertEquals('Komponen Baru', $post->rincian[0]['komponen']);
    }

    public function test_admin_dapat_menghapus_berita(): void
    {
        $post = Post::create([
            'title' => 'Berita Untuk Dihapus',
            'slug' => 'berita-untuk-dihapus',
            'category' => 'Informasi',
            'content' => 'Akan segera dihapus',
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
        ]);

        $response = $this->withCookies($this->adminCookie)->delete('/admin/news/' . $post->id);

        $response->assertRedirect('/admin/news');
        $this->assertDatabaseMissing('posts', ['id_post' => $post->id_post]);
    }

    public function test_admin_dapat_menyimpan_berita_dengan_cover_dan_banyak_gambar_pendukung(): void
    {
        Storage::fake('public');

        $coverImage = UploadedFile::fake()->image('cover-berita.jpg', 800, 600);
        $supporting1 = UploadedFile::fake()->image('dokumentasi-1.jpg', 800, 600);
        $supporting2 = UploadedFile::fake()->image('dokumentasi-2.jpg', 800, 600);

        $postData = [
            'title' => 'Festival Budaya dan Pesisir Mallusetasi',
            'category' => 'Masyarakat',
            'ringkasan' => 'Rangkaian festival budaya tahunan masyarakat pesisir.',
            'content' => 'Festival dihadiri oleh ribuan warga dan menampilkan ragam tradisi lokal pesisir Barru.',
            'thumbnail' => $coverImage,
            'gambar_pendukung' => [$supporting1, $supporting2],
            'keterangan_gambar_pendukung' => [
                'Pawai perahu hias nelayan di Pantai Kupa',
                'Penampilan tari tradisional pesisir oleh sanggar seni',
            ],
            'tanggal_kegiatan' => now()->toDateString(),
            'lokasi_kegiatan' => 'Pantai Kupa, Mallusetasi',
            'penyelenggara' => 'Dinas Pariwisata & Kantor Camat',
            'sumber' => 'Liputan Khusus',
            'is_published' => '1',
        ];

        $response = $this->withCookies($this->adminCookie)->post('/admin/news', $postData);

        $response->assertRedirect('/admin/news');
        $response->assertSessionHas('success');

        $post = Post::where('title', 'Festival Budaya dan Pesisir Mallusetasi')->first();
        $this->assertNotNull($post);
        $this->assertNotNull($post->thumbnail);
        $this->assertTrue($post->has_supporting_images);
        $this->assertEquals(3, $post->total_foto); // 1 Cover + 2 Pendukung
        $this->assertCount(2, $post->gambar_pendukung_list);
        $this->assertEquals('Pawai perahu hias nelayan di Pantai Kupa', $post->gambar_pendukung_list[0]['caption']);
        $this->assertEquals('Penampilan tari tradisional pesisir oleh sanggar seni', $post->gambar_pendukung_list[1]['caption']);

        // Pastikan berkas tersimpan di storage disk public
        Storage::disk('public')->assertExists($post->thumbnail);
        Storage::disk('public')->assertExists($post->gambar_pendukung_list[0]['path']);
        Storage::disk('public')->assertExists($post->gambar_pendukung_list[1]['path']);
    }

    public function test_publik_dapat_melihat_galeri_foto_pendukung_pada_detail_berita(): void
    {
        $post = Post::create([
            'title' => 'Kunjungan Kerja Bupati Barru di Mallusetasi',
            'slug' => 'kunjungan-kerja-bupati-barru-di-mallusetasi',
            'category' => 'Pemerintahan',
            'ringkasan' => 'Bupati Barru meninjau langsung progres pembangunan dermaga dan posyandu.',
            'content' => 'Bupati didampingi oleh Camat Mallusetasi berkeliling meninjau sarana umum.',
            'thumbnail' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80',
            'gambar_pendukung' => [
                [
                    'path' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
                    'caption' => 'Peninjauan langsung fisik pembangunan dermaga nelayan',
                ],
                [
                    'path' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=800&q=80',
                    'caption' => 'Dialog interaktif bersama tokoh masyarakat desa',
                ],
            ],
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
            'published_at' => now(),
        ]);

        $response = $this->get('/berita/' . $post->slug);

        $response->assertStatus(200);
        $response->assertSee('Kunjungan Kerja Bupati Barru di Mallusetasi');
        $response->assertSee('Peninjauan langsung fisik pembangunan dermaga nelayan');
        $response->assertSee('Dialog interaktif bersama tokoh masyarakat desa');
        $response->assertSee('startAutoSlide()');
        $response->assertDontSee('GALERI DOKUMENTASI');
        $response->assertDontSee('Foto Pendukung &amp; Momen Kegiatan');
        $response->assertDontSee('FOTO #2');
        $response->assertDontSee('FOTO #3');
        $response->assertDontSee('FOTO UTAMA (COVER)');
    }

    public function test_admin_dapat_memperbarui_dan_menghapus_foto_pendukung_tertentu(): void
    {
        Storage::fake('public');

        $initialCover = UploadedFile::fake()->image('cover.jpg', 600, 400)->store('posts', 'public');
        $initialSupp1 = UploadedFile::fake()->image('supp1.jpg', 600, 400)->store('posts/supporting', 'public');
        $initialSupp2 = UploadedFile::fake()->image('supp2.jpg', 600, 400)->store('posts/supporting', 'public');

        $post = Post::create([
            'title' => 'Sosialisasi Tata Ruang Kecamatan',
            'slug' => 'sosialisasi-tata-ruang-kecamatan',
            'category' => 'Pemerintahan',
            'content' => 'Sosialisasi pemetaan wilayah.',
            'thumbnail' => $initialCover,
            'gambar_pendukung' => [
                ['path' => $initialSupp1, 'caption' => 'Foto Awal 1'],
                ['path' => $initialSupp2, 'caption' => 'Foto Awal 2'],
            ],
            'is_published' => true,
            'author_id' => $this->adminUser->id_user,
        ]);

        $newSupp = UploadedFile::fake()->image('supp-baru.jpg', 600, 400);

        // Hanya pertahankan initialSupp1 (hapus initialSupp2) dan tambah 1 gambar baru
        $updateData = [
            'title' => 'Sosialisasi Tata Ruang Kecamatan (Revisi)',
            'category' => 'Pemerintahan',
            'content' => 'Sosialisasi pemetaan wilayah versi final.',
            'existing_gambar_pendukung' => [$initialSupp1],
            'existing_keterangan_gambar_pendukung' => ['Foto Awal 1 Terupdate'],
            'gambar_pendukung' => [$newSupp],
            'keterangan_gambar_pendukung' => ['Foto Tambahan Baru'],
            'is_published' => '1',
        ];

        $response = $this->withCookies($this->adminCookie)->put('/admin/news/' . $post->id, $updateData);

        $response->assertRedirect('/admin/news');
        $post->refresh();

        $this->assertCount(2, $post->gambar_pendukung_list);
        $this->assertEquals($initialSupp1, $post->gambar_pendukung_list[0]['path']);
        $this->assertEquals('Foto Awal 1 Terupdate', $post->gambar_pendukung_list[0]['caption']);
        $this->assertEquals('Foto Tambahan Baru', $post->gambar_pendukung_list[1]['caption']);

        // File initialSupp2 yang dibuang harusnya dihapus dari storage disk
        Storage::disk('public')->assertMissing($initialSupp2);
        Storage::disk('public')->assertExists($initialSupp1);
        Storage::disk('public')->assertExists($post->gambar_pendukung_list[1]['path']);
    }
}
