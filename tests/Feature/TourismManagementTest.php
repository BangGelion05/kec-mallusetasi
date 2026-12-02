<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use App\Services\JwtAuthService;
use App\Services\TourismService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourismManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        Profile::create([
            'office_name' => 'Kecamatan Mallusetasi',
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '19800101 200501 1 001',
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8000,
            'area_size' => 216.58,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.tourism@mallusetasi.go.id',
            'nama' => 'Admin Pariwisata',
            'password' => Hash::make('password123'),
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);

        TourismService::resetToDefault();
    }

    public function test_public_tourism_index_page_loads_successfully(): void
    {
        $response = $this->get('/pariwisata');

        $response->assertStatus(200);
        $response->assertSee('Pesona Pariwisata');
        $response->assertSee('Pulau Dutungan');
        $response->assertSee('Pantai Kupa');
        $response->assertSee('Pantai Ujung Batu');
    }

    public function test_public_tourism_show_page_loads_for_valid_slug(): void
    {
        $response = $this->get('/pariwisata/pulau-dutungan');

        $response->assertStatus(200);
        $response->assertSee('Pulau Dutungan (Pantai Dutungan)');
        $response->assertSee('Berapa Jarak ke Pulau Dutungan');
        $response->assertSee('Daya Tarik Utama');
        $response->assertSee('Fasilitas Tersedia');
    }

    public function test_public_tourism_show_page_returns_404_for_invalid_slug(): void
    {
        $response = $this->get('/pariwisata/destinasi-fiktif-tidak-ada');

        $response->assertStatus(404);
    }

    public function test_admin_tourism_index_page_is_accessible_and_connected(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get('/admin/pariwisata');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Destinasi Pariwisata Mallusetasi');
        $response->assertSee('Pulau Dutungan');
        $response->assertSee('Pantai Kupa');
        $response->assertSee('Destinasi Pariwisata');
        $response->assertSee('Tambah Objek Wisata');

        // Memastikan tombol-tombol yang mengarah ke web publik telah dihapus
        $response->assertDontSee('Buka Web Publik Pariwisata');
        $response->assertDontSee('Lihat Tampilan Warga');
        $response->assertDontSee('Web Publik');

        // Memastikan kolom Koordinat GPS, Jam & Tiket, dan Galeri telah dihapus dari tabel
        $response->assertDontSee('<th class="py-4 px-6">Koordinat GPS</th>', false);
        $response->assertDontSee('<th class="py-4 px-6">Jam & Tiket</th>', false);
        $response->assertDontSee('<th class="py-4 px-6">Galeri</th>', false);
    }

    public function test_admin_tourism_create_page_loads_properly(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get('/admin/pariwisata/create');

        $response->assertStatus(200);
        $response->assertSee('Tambah Objek Wisata');
        $response->assertSee('Formulir Objek Wisata Baru');
        $response->assertSee('Garis Lintang');
        $response->assertSee('Simpan & Terbitkan Objek Wisata', false);
    }

    public function test_admin_can_create_new_tourism_destination(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post('/admin/pariwisata', [
                'nama' => 'Pantai Bahari Baru Mallusetasi',
                'kategori' => 'Wisata Bahari & Terumbu Karang',
                'tagline' => 'Destinasi wisata bahari baru di pesisir Barru',
                'lokasi' => 'Dusun Baru, Desa Bojo, Kec. Mallusetasi',
                'desa' => 'Desa Bojo',
                'latitude' => -4.1025,
                'longitude' => 119.6210,
                'jam_operasional' => '07.00 – 19.00 WITA',
                'tiket_masuk' => 'Rp15.000 / orang',
                'ringkasan' => 'Pantai bahari baru dengan pesona terumbu karang yang eksotis dan pasir putih bersih.',
                'foto_utama' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'deskripsi_paragraf' => [
                    'Destinasi wisata baru yang menyuguhkan keindahan bahari pesisir Bojo.',
                    'Dilengkapi fasilitas lengkap dan aman bagi seluruh keluarga.'
                ],
                'daya_tarik' => [
                    'Pasir pantai bersih',
                    'Spot foto matahari terbenam'
                ],
                'fasilitas' => [
                    'Gazebo keluarga',
                    'Kamar bilas air tawar'
                ],
                'tips_berkunjung' => [
                    'Bawa kamera untuk berfoto'
                ]
            ]);

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');

        $created = TourismService::getBySlug('pantai-bahari-baru-mallusetasi');
        $this->assertNotNull($created);
        $this->assertEquals('Pantai Bahari Baru Mallusetasi', $created['nama']);
        $this->assertEquals('Desa Bojo', $created['desa']);
        $this->assertEquals('Rp15.000 / orang', $created['tiket_masuk']);
    }

    public function test_admin_can_delete_tourism_destination(): void
    {
        // Buat satu data wisata sementara untuk dihapus
        TourismService::create([
            'nama' => 'Wisata Sementara Hapus',
            'kategori' => 'Wisata Uji',
            'desa' => 'Desa Cilellang',
            'latitude' => -4.2000,
            'longitude' => 119.6100,
            'jam_operasional' => '24 Jam',
            'tiket_masuk' => 'Gratis',
            'ringkasan' => 'Wisata yang akan dihapus.',
        ]);

        $slug = 'wisata-sementara-hapus';
        $this->assertNotNull(TourismService::getBySlug($slug));

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->delete("/admin/pariwisata/{$slug}");

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');

        $this->assertNull(TourismService::getBySlug($slug));
    }

    public function test_admin_tourism_edit_page_loads_properly(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get('/admin/pariwisata/pulau-dutungan/edit');

        $response->assertStatus(200);
        $response->assertSee('Kelola Objek Wisata');
        $response->assertSee('Pulau Dutungan');
        $response->assertSee('Garis Lintang');
        $response->assertDontSee('Lihat di Web Publik');
    }

    public function test_admin_can_update_tourism_destination(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->put('/admin/pariwisata/pulau-dutungan', [
                'nama' => 'Pulau Dutungan Bahari Update',
                'kategori' => 'Wisata Bahari Unggulan',
                'tagline' => 'Pulau terindah di Mallusetasi',
                'lokasi' => 'Desa Cilellang, Mallusetasi',
                'desa' => 'Desa Cilellang',
                'latitude' => -4.2045,
                'longitude' => 119.6172,
                'jam_operasional' => '24 Jam Operasional',
                'tiket_masuk' => 'Rp55.000 / orang',
                'ringkasan' => 'Ringkasan terbaru pulau dutungan yang diperbarui dari admin.',
            ]);

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');

        $updated = TourismService::getBySlug('pulau-dutungan');
        $this->assertEquals('Pulau Dutungan Bahari Update', $updated['nama']);
        $this->assertEquals('Rp55.000 / orang', $updated['tiket_masuk']);
    }

    public function test_admin_can_reset_tourism_destinations_to_default(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post('/admin/pariwisata/reset');

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');
    }

    public function test_admin_can_create_new_tourism_destination_with_file_uploads(): void
    {
        Storage::fake('public');

        $coverFile = UploadedFile::fake()->image('wisata_pantai.jpg', 800, 600);
        $galeri1 = UploadedFile::fake()->image('spot1.png', 800, 600);
        $galeri2 = UploadedFile::fake()->image('spot2.png', 800, 600);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post('/admin/pariwisata', [
                'nama' => 'Pantai Unggah File Mallusetasi',
                'kategori' => 'Wisata Bahari',
                'tagline' => 'Wisata unggah berkas',
                'lokasi' => 'Desa Bojo',
                'desa' => 'Desa Bojo',
                'latitude' => -4.1111,
                'longitude' => 119.6222,
                'jam_operasional' => '08.00 - 17.00 WITA',
                'tiket_masuk' => 'Rp10.000',
                'ringkasan' => 'Destinasi dengan upload foto langsung.',
                'foto_utama' => $coverFile,
                'galeri' => [$galeri1, $galeri2],
            ]);

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');

        $created = TourismService::getBySlug('pantai-unggah-file-mallusetasi');
        $this->assertNotNull($created);
        $this->assertStringStartsWith('/storage/tourism/', $created['foto_utama']);
        $this->assertCount(2, $created['galeri']);
        $this->assertStringStartsWith('/storage/tourism/galeri/', $created['galeri'][0]);

        // Verifikasi fisik file tersimpan di storage disk public
        $storedCover = str_replace('/storage/', '', $created['foto_utama']);
        Storage::disk('public')->assertExists($storedCover);

        $storedGaleri1 = str_replace('/storage/', '', $created['galeri'][0]);
        Storage::disk('public')->assertExists($storedGaleri1);
    }

    public function test_admin_can_update_tourism_destination_with_file_upload(): void
    {
        Storage::fake('public');

        $newCover = UploadedFile::fake()->image('new_dutungan_cover.jpg');
        $newGaleri = UploadedFile::fake()->image('new_galeri.jpg');

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->put('/admin/pariwisata/pulau-dutungan', [
                'nama' => 'Pulau Dutungan Upload Baru',
                'kategori' => 'Wisata Bahari',
                'lokasi' => 'Desa Cilellang',
                'desa' => 'Desa Cilellang',
                'latitude' => -4.2045,
                'longitude' => 119.6172,
                'jam_operasional' => '24 Jam',
                'tiket_masuk' => 'Rp50.000',
                'ringkasan' => 'Wisata diperbarui dengan upload foto baru.',
                'foto_utama' => $newCover,
                'galeri' => [$newGaleri],
                'existing_galeri' => ['https://images.unsplash.com/photo-kept.jpg'],
            ]);

        $response->assertRedirect('/admin/pariwisata');
        $response->assertSessionHas('success');

        $updated = TourismService::getBySlug('pulau-dutungan');
        $this->assertStringStartsWith('/storage/tourism/', $updated['foto_utama']);
        $storedCover = str_replace('/storage/', '', $updated['foto_utama']);
        Storage::disk('public')->assertExists($storedCover);

        // Galeri harus memuat foto existing yang dipertahankan + foto baru yang diunggah
        $this->assertCount(2, $updated['galeri']);
        $this->assertContains('https://images.unsplash.com/photo-kept.jpg', $updated['galeri']);
    }
}
