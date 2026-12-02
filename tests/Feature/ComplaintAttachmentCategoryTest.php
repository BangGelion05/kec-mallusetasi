<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComplaintAttachmentCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->village = Village::first() ?? Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'code' => '7311011001',
        ]);
    }

    public function test_category_requiring_attachment_fails_without_evidence_photo(): void
    {
        $response = $this->post(route('complaints.store'), [
            'sender_name' => 'Warga Mallusetasi',
            'phone' => '081234567890',
            'village_id' => $this->village->id_village ?? $this->village->id,
            'category' => 'Infrastruktur & Fasilitas Umum',
            'location' => 'Jalan Poros Bojo Baru',
            'review_content' => 'Ada jalan berlubang cukup parah di depan lorong.',
        ]);

        $response->assertSessionHasErrors('evidence_photo');
        $this->assertDatabaseMissing('complaints', [
            'sender_name' => 'Warga Mallusetasi',
            'category' => 'Infrastruktur & Fasilitas Umum',
        ]);
    }

    public function test_category_requiring_attachment_succeeds_with_evidence_photo(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('foto_jalan_rusak.jpg', 500, 'image/jpeg');

        $response = $this->post(route('complaints.store'), [
            'sender_name' => 'Warga Mallusetasi',
            'phone' => '081234567890',
            'village_id' => $this->village->id_village ?? $this->village->id,
            'category' => 'Infrastruktur & Fasilitas Umum',
            'location' => 'Jalan Poros Bojo Baru',
            'review_content' => 'Ada jalan berlubang cukup parah di depan lorong.',
            'evidence_photo' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'sender_name' => 'Warga Mallusetasi',
            'category' => 'Infrastruktur & Fasilitas Umum',
        ]);

        $complaint = Complaint::where('sender_name', 'Warga Mallusetasi')->first();
        $this->assertNotNull($complaint);
        $this->assertNotNull($complaint->evidence_photo);
    }

    public function test_category_not_requiring_attachment_succeeds_without_evidence_photo(): void
    {
        $response = $this->post(route('complaints.store'), [
            'sender_name' => 'Sitti Aminah',
            'phone' => '085299887766',
            'village_id' => $this->village->id_village ?? $this->village->id,
            'category' => 'Pelayanan Publik & Administrasi',
            'location' => 'Kantor Camat Mallusetasi',
            'review_content' => 'Terima kasih atas pelayanan e-KTP yang cepat dan ramah.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'sender_name' => 'Sitti Aminah',
            'category' => 'Pelayanan Publik & Administrasi',
            'evidence_photo' => null,
        ]);
    }

    public function test_public_complaint_page_renders_attachment_requirements_properly(): void
    {
        $response = $this->get(route('complaints.index'));

        $response->assertStatus(200);
        $response->assertSee('Lampiran Bukti Pendukung');
        $response->assertSee('Infrastruktur & Fasilitas Umum (Jalan, Jembatan, Drainase)', false);
        $response->assertSee('Pelayanan Publik & Administrasi', false);
        $response->assertDontSee('[Wajib Lampiran]');
        $response->assertDontSee('(Lampiran Opsional)');
        $response->assertSee('isAttachmentRequired');
    }
}
