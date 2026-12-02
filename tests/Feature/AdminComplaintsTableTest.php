<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminComplaintsTableTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'code' => '7311021001',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Pengaduan',
            'email' => 'admin.pengaduan@mallusetasi.go.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_complaints_table_has_exactly_4_columns_and_view_detail_modal(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'ADU-2026-TEST',
            'sender_name' => 'Warga Mallusetasi',
            'phone' => '081234567890',
            'category' => 'Infrastruktur Jalan',
            'location' => 'Jl. Poros Palanro KM 2',
            'village_id' => $this->village->id_village,
            'review_content' => 'Lampu penerangan jalan padam di sekitar tikungan jalan poros.',
            'status' => 'unread',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.complaints.index'));

        $response->assertOk();
        // Memeriksa persis 4 kolom tabel
        $response->assertSee('Nomor & Pelapor');
        $response->assertSee('Kategori & Wilayah');
        $response->assertSee('Status');
        $response->assertSee('Aksi');

        // Memastikan kolom yang terlalu banyak sebelumnya sudah dipadatkan
        $response->assertDontSee('<th class="py-4 px-5">Isi Laporan Ringkas</th>', false);
        $response->assertDontSee('<th class="py-4 px-5">Desa / Kelurahan</th>', false);

        // Memeriksa tombol View Detail & Tindak Lanjut
        $response->assertSee('View Detail');
        $response->assertSee('Tindak Lanjut');
        $response->assertSee('ADU-2026-TEST');
        $response->assertSee('Warga Mallusetasi');

        // Memeriksa elemen Modal View Detail
        $response->assertSee('x-show="detailModal"', false);
        $response->assertSee('RINCIAN PENGADUAN WARGA');
    }

    public function test_admin_can_access_complaint_show_page(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'ADU-2026-SHOW',
            'sender_name' => 'Baharuddin',
            'phone' => '08987654321',
            'category' => 'Pelayanan Publik',
            'location' => 'Kantor Desa Bojo',
            'village_id' => $this->village->id_village,
            'review_content' => 'Permohonan informasi waktu pelayanan kantor camat pada hari libur.',
            'status' => 'read',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.complaints.show', $complaint->id));

        $response->assertOk();
        $response->assertSee('ADU-2026-SHOW');
        $response->assertSee('Baharuddin');
        $response->assertSee('Keputusan verifikasi');
    }
}
