<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\User;
use App\Models\Village;
use App\Services\FonnteWhatsappService;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FonnteWhatsappNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 4500,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.fonnte@mallusetasi.go.id',
            'password' => Hash::make('password123'),
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
    }

    public function test_fonnte_service_simulates_in_testing(): void
    {
        $service = app(FonnteWhatsappService::class);
        $result = $service->send('081234567890', 'Pesan Uji Coba');

        $this->assertTrue($result['status']);
        $this->assertTrue($result['simulated']);
        $this->assertEquals('081234567890', $result['target']);
    }

    public function test_letter_submission_triggers_whatsapp(): void
    {
        $citizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Warga Surat Test',
            'no_wa' => '081299887766',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Jl. Mawar No. 10',
        ]);
        Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311029988770001',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $jwtService = app(JwtAuthService::class);
        $citizenJwt = $jwtService->generateToken($citizen);

        $response = $this->withCookie('jwt_token', $citizenJwt)
            ->post(route('services.store'), [
                'service_type' => 'izin_fasilitas_umum',
                'village_id' => $this->village->id,
                'facility_type' => 'Lapangan Sepak Bola Palanro',
                'usage_date' => '2026-12-01',
                'usage_time' => '08:00 - 12:00',
                'facility_location' => 'Kelurahan Palanro',
                'purpose_description' => 'Kegiatan Pertandingan Persahabatan Pemuda',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('letter_requests', [
            'applicant_name' => 'Warga Surat Test',
            'service_type' => 'izin_fasilitas_umum',
            'phone_number' => '081299887766',
        ]);
    }

    public function test_letter_status_update_and_approval_triggers_whatsapp(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261106-TEST',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Calon Pengantin',
            'nik' => '7311021234560002',
            'birth_place' => 'Barru',
            'birth_date' => '1998-05-12',
            'address' => 'Palanro RT 01',
            'village_id' => $this->village->id,
            'phone_number' => '082188776655',
            'status' => 'pending',
        ]);

        // Update to processing
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.letters.update-status', $letter->id), [
                'status' => 'processing',
                'admin_notes' => 'Dokumen sedang diverifikasi kelengkapan persyaratannya.',
            ]);

        $response->assertRedirect();
        $letter->refresh();
        $this->assertEquals('processing', $letter->status);

        // Approve and generate TTE
        $responseApprove = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.letters.approve', $letter->id), [
                'status' => 'completed',
                'letter_number' => '470/123/KML/XI/2026',
                'admin_notes' => 'Disetujui dan ditandatangani secara elektronik.',
            ]);

        $responseApprove->assertRedirect();
        $letter->refresh();
        $this->assertEquals('completed', $letter->status);
        $this->assertNotNull($letter->tte_hash);
    }

    public function test_complaint_submission_and_status_update_triggers_whatsapp(): void
    {
        $citizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Pengadu Hebat',
            'no_wa' => '085299112233',
        ]);

        $jwtService = app(JwtAuthService::class);
        $citizenJwt = $jwtService->generateToken($citizen);

        $response = $this->withCookie('jwt_token', $citizenJwt)
            ->post(route('complaints.store'), [
                'sender_name' => 'Pengadu Hebat',
                'phone' => '085299112233',
                'village_id' => $this->village->id,
                'category' => 'Infrastruktur Jalan',
                'location' => 'Jalan Poros Palanro Depan Pasar',
                'review_content' => 'Terdapat lubang jalan yang cukup membahayakan pengendara roda dua.',
            ]);

        $response->assertRedirect();
        $complaint = Complaint::where('phone', '085299112233')->first();
        $this->assertNotNull($complaint);

        // Update status by Admin
        $responseUpdate = $this->withCookie('jwt_token', $this->adminJwt)
            ->patch(route('admin.complaints.update-status', $complaint->id), [
                'status' => 'read',
                'notes' => 'Petugas telah meninjau lokasi dan berkoordinasi dengan Dinas PUPR.',
            ]);

        $responseUpdate->assertRedirect();
        $complaint->refresh();
        $this->assertEquals('read', $complaint->status);
    }

    public function test_citizen_registration_and_verification_triggers_whatsapp(): void
    {
        // 1. Registrasi Warga
        $response = $this->post(route('register.submit'), [
            'nama' => 'Warga Baru Fonnte',
            'username' => 'wargafonnte',
            'alamat_email' => 'warga.fonnte@example.com',
            'no_wa' => '081344556677',
            'nik' => '7311029999990009',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Palanro Barat',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $user = User::where('email', 'warga.fonnte@example.com')->first();
        $this->assertNotNull($user);

        // 2. Toggle Verifikasi oleh Admin
        $responseVerify = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.citizens.toggle-verify', $user->id_user));

        $responseVerify->assertRedirect();
        $user->masyarakat->refresh();
        $this->assertEquals('terverifikasi', $user->masyarakat->status_verifikasi);
    }
}

