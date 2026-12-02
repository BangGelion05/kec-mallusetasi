<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LetterAuthAndSyncTest extends TestCase
{
    use RefreshDatabase;

    protected Village $village;
    protected User $admin;
    protected User $citizen;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'code' => '7310050004',
            'population_count' => 5200,
            'head_name' => 'H. Basri, S.Sos',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->citizen = User::create([
            'name' => 'Andi Warga',
            'nama' => 'Andi Warga',
            'email' => 'warga@mallusetasi.go.id',
            'no_wa' => '081242334455',
            'alamat' => 'Jl. Poros Palanro No. 12',
            'desa_kelurahan' => 'Kelurahan Palanro',
            'role' => 'masyarakat',
            'password' => Hash::make('password'),
        ]);

        Masyarakat::create([
            'user_id' => $this->citizen->id_user,
            'nik' => '7311021204980001',
            'status_verifikasi' => 'terverifikasi',
        ]);
        $this->citizen->load('masyarakat');
    }

    public function test_authenticated_citizen_with_complete_profile_can_submit_letter(): void
    {
        $response = $this->actingAs($this->citizen)->post(route('services.store'), [
            'service_type' => 'rekomendasi_nikah',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'religion' => 'Islam',
            'job' => 'Wiraswasta',
            'address' => 'Jl. Poros Palanro No. 12',
            'village_id' => $this->village->id,
            'marriage_location' => 'KUA Mallusetasi',
            'phone_number' => '081242334455',
        ]);

        $letter = LetterRequest::latest('id')->first();
        $this->assertNotNull($letter);
        $this->assertEquals($this->citizen->id_user, $letter->user_id);
        $this->assertEquals('7311021204980001', $letter->nik);
        $this->assertEquals('Andi Warga', $letter->applicant_name);
        $response->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
    }

    public function test_admin_can_access_letter_by_tracking_code_slug(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261106-ABCD',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Andi Warga',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081242334455',
            'status' => 'pending',
        ]);

        // Akses via tracking_code / slug
        $response = $this->actingAs($this->admin)->get("/admin/surat/{$letter->tracking_code}");
        $response->assertStatus(200);
        $response->assertSee('MLS-20261106-ABCD');
        $response->assertSee('Andi Warga');

        // Akses via numeric ID
        $responseId = $this->actingAs($this->admin)->get("/admin/surat/{$letter->id}");
        $responseId->assertStatus(200);
        $responseId->assertSee('MLS-20261106-ABCD');
    }

    public function test_citizen_history_displays_real_letter_and_complaint(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261106-HIST',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Andi Warga',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081242334455',
            'status' => 'processing',
        ]);

        $response = $this->actingAs($this->citizen)->get(route('account.history'));
        $response->assertStatus(200);
        $response->assertSee('MLS-20261106-HIST');
        $response->assertSee('Surat Rekomendasi Nikah');
        $response->assertSee('Sedang Diproses');
        $response->assertDontSee('SUR-2026-001'); // Memastikan data dummy lama sudah hilang
    }

    public function test_admin_can_access_create_offline_letter_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.letters.create'));
        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Surat Offline');
        $response->assertSee('1. Pilih Jenis Layanan Surat');
        $response->assertSee('2. Data Pemohon Rekomendasi Nikah');
        $response->assertSee('Kontak Pemohon');
        $response->assertSee('Alur Pelayanan Offline');
        $response->assertSee('Checklist Berkas Fisik Wajib');
        $response->assertSee('Palanro');
    }

    public function test_admin_can_submit_offline_rekomendasi_nikah_letter(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Warga Offline Mallu',
            'nik' => '7310051205900001',
            'birth_place' => 'Palanro',
            'birth_date' => '1990-05-12',
            'religion' => 'Islam',
            'job' => 'Petani',
            'address' => 'Lingkungan Palanro Timur',
            'village_id' => $this->village->id,
            'marriage_location' => 'KUA Mallusetasi',
            'phone_number' => '081299887766',
            'sub_type_note' => 'Didaftarkan di loket kecamatan',
        ]);

        $response->assertRedirect(route('admin.letters.index'));
        $response->assertSessionHas('success');

        $letter = LetterRequest::where('nik', '7310051205900001')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('Warga Offline Mallu', $letter->applicant_name);
        $this->assertEquals('rekomendasi_nikah', $letter->service_type);
        $this->assertEquals('pending', $letter->status);
    }

    public function test_admin_can_submit_offline_izin_fasilitas_umum_letter(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Panitia HUT Barru',
            'nik' => '7310051111880002',
            'village_id' => $this->village->id,
            'facility_type' => 'Lapangan Sepak Bola Palanro',
            'usage_date' => '2026-11-20',
            'usage_time' => '08:00 - 17:00 WITA',
            'facility_location' => 'Palanro, Mallusetasi',
            'purpose_description' => 'Turnamen sepak bola antar desa se-Kecamatan Mallusetasi',
            'phone_number' => '081233445566',
        ]);

        $response->assertRedirect(route('admin.letters.index'));
        $response->assertSessionHas('success');

        $letter = LetterRequest::where('applicant_name', 'Panitia HUT Barru')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('izin_fasilitas_umum', $letter->service_type);
    }

    public function test_admin_offline_form_validation_returns_clear_indonesian_errors(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => '', // kosong
            'nik' => '', // kosong
            'village_id' => '', // kosong
        ]);

        $response->assertSessionHasErrors([
            'applicant_name' => 'Nama lengkap pemohon wajib diisi.',
            'nik' => 'Nomor Induk Kependudukan (NIK) pemohon wajib diisi (16 digit).',
            'village_id' => 'Asal kelurahan atau desa warga wajib dipilih.',
        ]);
    }
}

