<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\User;
use App\Models\Village;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CitizenHistoryPaginationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Village $village;
    protected array $cookies;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'code' => '7311021001',
            'is_active' => true,
        ]);

        $this->user = User::create([
            'nama' => 'Warga Mallusetasi Test',
            'name' => 'wargatest',
            'email' => 'warga.test@mallusetasi.go.id',
            'no_wa' => '081234567899',
            'desa_kelurahan' => 'Palanro',
            'role' => 'masyarakat',
            'password' => Hash::make('password'),
        ]);

        Masyarakat::create([
            'user_id' => $this->user->id_user,
            'nik' => '7311021234567890',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $jwtService = app(JwtAuthService::class);
        $token = $jwtService->generateToken($this->user);
        $this->cookies = [$jwtService->getCookieName() => $token];
    }

    public function test_history_page_paginates_letters_to_5_items_per_page(): void
    {
        // Buat 7 surat untuk user ini dengan timestamps bertingkat
        for ($i = 1; $i <= 7; $i++) {
            $letter = LetterRequest::create([
                'user_id' => $this->user->id_user,
                'tracking_code' => "MLS-TEST-LET-$i",
                'service_type' => 'rekomendasi_nikah',
                'applicant_name' => $this->user->nama,
                'nik' => '7311021234567890',
                'address' => 'Palanro',
                'village_id' => $this->village->id,
                'phone_number' => $this->user->no_wa,
                'status' => 'pending',
            ]);
            $letter->timestamps = false;
            $letter->created_at = now()->subMinutes(10 - $i);
            $letter->saveQuietly();
        }

        // Akses halaman riwayat
        $response = $this->withCookies($this->cookies)->get(route('account.history'));

        $response->assertStatus(200);
        $response->assertSee('Permohonan Surat Online (7)');
        
        // Halaman pertama menampilkan 5 data terbaru ($i = 7, 6, 5, 4, 3)
        $response->assertSee('MLS-TEST-LET-7');
        $response->assertSee('MLS-TEST-LET-3');
        $response->assertDontSee('MLS-TEST-LET-2');
        $response->assertDontSee('MLS-TEST-LET-1');

        // Navigasi halaman kedua
        $responsePage2 = $this->withCookies($this->cookies)->get(route('account.history', ['letters_page' => 2]));
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('MLS-TEST-LET-2');
        $responsePage2->assertSee('MLS-TEST-LET-1');
        $responsePage2->assertDontSee('MLS-TEST-LET-7');
    }

    public function test_history_page_paginates_complaints_to_5_items_per_page(): void
    {
        // Buat 8 pengaduan untuk user ini dengan timestamps bertingkat
        for ($i = 1; $i <= 8; $i++) {
            $complaint = Complaint::create([
                'user_id' => $this->user->id_user,
                'ticket_number' => "ADU-TEST-$i",
                'category' => 'Infrastruktur Jalan',
                'review_content' => "Isi pengaduan ke-$i jalan berlubang di Palanro",
                'location' => 'Palanro',
                'sender_name' => $this->user->nama,
                'phone' => $this->user->no_wa,
                'village_id' => $this->village->id_village,
                'status' => 'read',
            ]);
            $complaint->timestamps = false;
            $complaint->created_at = now()->subMinutes(10 - $i);
            $complaint->saveQuietly();
        }

        // Akses halaman riwayat
        $response = $this->withCookies($this->cookies)->get(route('account.history'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Pengaduan (8)');

        // Halaman pertama menampilkan 5 data terbaru ($i = 8, 7, 6, 5, 4)
        $response->assertSee('ADU-TEST-8');
        $response->assertSee('ADU-TEST-4');
        $response->assertDontSee('ADU-TEST-3');
        $response->assertDontSee('ADU-TEST-1');

        // Navigasi ke halaman kedua
        $responsePage2 = $this->withCookies($this->cookies)->get(route('account.history', ['complaints_page' => 2]));
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('ADU-TEST-3');
        $responsePage2->assertSee('ADU-TEST-1');
        $responsePage2->assertDontSee('ADU-TEST-8');
    }
}
