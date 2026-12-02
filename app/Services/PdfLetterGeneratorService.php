<?php

namespace App\Services;

use App\Models\ElectronicSignature;
use App\Models\LetterRequest;
use App\Models\Profile;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PdfLetterGeneratorService
{
    /**
     * Generate official PDF document with Electronic Signature (TTE)
     */
    public function generate(LetterRequest $letterRequest, ?string $customLetterNumber = null, ?string $adminNotes = null, bool $forceNewHash = true): LetterRequest
    {
        $profile = Profile::first();

        // 1. Pastikan nomor surat resmi tersedia sesuai template resmi (bagian /   / dikosongkan untuk ditulis manual dengan pulpen)
        if ($customLetterNumber) {
            if (preg_match('/\/[0-9a-f\-]{8,}\//i', $customLetterNumber)) {
                $customLetterNumber = preg_replace('/\/[0-9a-f\-]{8,}\//i', '/   /', $customLetterNumber);
            }
            $letterRequest->letter_number = $customLetterNumber;
        } elseif (! $letterRequest->letter_number || preg_match('/\/[0-9a-f\-]{8,}\//i', $letterRequest->letter_number)) {
            $letterRequest->letter_number = match ($letterRequest->service_type) {
                'rekomendasi_nikah', 'dispensasi_nikah' => '400.8.1/   /Kec. Mallusetasi',
                'izin_fasilitas_umum' => '000.1.4/   /Kec. Mallusetasi',
                default => '000.1.4/   /Kec. Mallusetasi',
            };
        }

        if ($adminNotes !== null) {
            $letterRequest->admin_notes = $adminNotes;
        }

        // 2. Setiap penandatanganan memiliki ID TTE unik mandiri
        $tteId = ElectronicSignature::generateUniqueTteId();
        $letterRequest->approved_at = now();
        $letterRequest->status = 'completed';

        // 3. Generate QR Code TTE beresolusi tinggi yang mengarah ke URL verifikasi publik
        $verificationUrl = route('verify-tte', ['hash' => $tteId]);
        $qrCodeSvg = QrCode::format('svg')
            ->size(105)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($verificationUrl);

        $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);

        // Logo Barru Base64 untuk memastikan rendering sempurna di DomPDF
        $logoPath = public_path('images/logo-barru.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        // 4. Pilih template Blade yang sesuai
        $viewName = match ($letterRequest->service_type) {
            'rekomendasi_nikah', 'dispensasi_nikah' => 'pdf.rekomendasi_nikah',
            'izin_fasilitas_umum' => 'pdf.izin_fasilitas',
            'legalisasi_umum' => 'pdf.legalisasi_surat',
            default => 'pdf.rekomendasi_nikah',
        };

        // Format tanggal kedinasan
        $dateSource = $letterRequest->approved_at ?: ($letterRequest->created_at ?: now());
        $printedAtDate = Carbon::parse($dateSource)->translatedFormat('d F Y');
        $printedDateMonthYear = Carbon::parse($dateSource)->translatedFormat('F Y');

        $formattedBirthDate = $letterRequest->birth_date
            ? Carbon::parse($letterRequest->birth_date)->translatedFormat('d F Y')
            : '-';

        $formattedUsageDate = null;
        if (! empty($letterRequest->usage_date)) {
            try {
                $formattedUsageDate = Carbon::parse($letterRequest->usage_date)->translatedFormat('l, d F Y');
            } catch (\Exception $e) {
                $formattedUsageDate = $letterRequest->usage_date;
            }
        }

        // Format Alamat Lengkap
        $villageName = $letterRequest->village ? $letterRequest->village->name : '';
        $villageType = $letterRequest->village && $letterRequest->village->type === 'Kelurahan' ? 'Kel. ' : 'Desa ';
        $rawAddress = trim($letterRequest->address ?? '');

        if (! empty($rawAddress)) {
            if (str_contains(strtolower($rawAddress), 'mallusetasi')) {
                $fullAddress = $rawAddress;
            } else {
                $parts = [$rawAddress];
                if ($villageName && ! str_contains(strtolower($rawAddress), strtolower($villageName))) {
                    $parts[] = $villageType . $villageName;
                }
                $parts[] = 'Kec. Mallusetasi, Kab. Barru';
                $fullAddress = implode(', ', $parts);
            }
        } else {
            $fullAddress = ($villageName ? ($villageType . $villageName . ', ') : '') . 'Kec. Mallusetasi, Kab. Barru';
        }

        // Data Pejabat Penandatangan Camat Mallusetasi
        $camatName = $profile?->camat_name ?: 'Cakke, S.Kom';
        $camatNip = $profile?->camat_nip ?: '198105142006041014';
        $camatPangkat = 'Pembina Tk. I';

        // Data referensi surat pengantar pemohon (jika ada)
        $formData = $letterRequest->form_data ?? [];
        $referenceNumber = $formData['reference_number'] ?? null;
        $referenceDate = $formData['reference_date'] ?? null;
        if (! empty($referenceDate)) {
            try {
                $referenceDate = Carbon::parse($referenceDate)->translatedFormat('d F Y');
            } catch (\Exception $e) {
                // Biarkan apa adanya jika sudah format teks
            }
        }

        // Metadata TTE Resmi
        $tteJabatan = 'Camat Mallusetasi';
        $tteUnitKerja = 'Kecamatan Mallusetasi';
        $tteInstansi = 'Pemerintah Kabupaten Barru';
        $tteSignedAt = Carbon::parse($letterRequest->approved_at ?? now())->translatedFormat('l, d F Y, H:i:s') . ' WITA';

        $data = [
            'letter' => $letterRequest,
            'profile' => $profile,
            'qrCode' => $qrCodeBase64,
            'logoBase64' => $logoBase64,
            'verificationUrl' => $verificationUrl,
            'printedAt' => $printedAtDate,
            'printedAtDate' => $printedAtDate,
            'printedDateMonthYear' => $printedDateMonthYear,
            'formattedBirthDate' => $formattedBirthDate,
            'formattedUsageDate' => $formattedUsageDate,
            'fullAddress' => $fullAddress,
            'camatName' => $camatName,
            'camatNip' => $camatNip,
            'camatPangkat' => $camatPangkat,
            'referenceNumber' => $referenceNumber,
            'referenceDate' => $referenceDate,
            'tteSignature' => null,
            'qrLayout' => $profile->settings['qr_layout'] ?? 'qr_text',
            'tteJabatan' => $tteJabatan,
            'tteUnitKerja' => $tteUnitKerja,
            'tteInstansi' => $tteInstansi,
            'tteSignedAt' => $tteSignedAt,
            'tteHash' => $tteId,
        ];

        $pdf = Pdf::loadView($viewName, $data)
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Times-Roman',
            ]);

        // 5. Simpan file PDF ke storage
        $directory = 'letters';
        if (! Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        $fileName = "{$directory}/{$letterRequest->tracking_code}.pdf";
        Storage::disk('public')->put($fileName, $pdf->output());

        // 6. Hitung nilai SHA-256 riil dari dokumen PDF yang telah dibubuhi TTE
        $fullPath = Storage::disk('public')->path($fileName);
        $realSha256Hash = hash_file('sha256', $fullPath);
        $fileSize = file_exists($fullPath) ? filesize($fullPath) : strlen($pdf->output());

        $letterRequest->tte_hash = $realSha256Hash;
        $letterRequest->pdf_file_path = $fileName;
        $letterRequest->save();

        // 7. Simpan rekaman TTE permanen ke basis data (tidak tertimpa walau ada surat baru)
        ElectronicSignature::create([
            'tte_id' => $tteId,
            'letter_request_id' => $letterRequest->id_letter_request,
            'letter_number' => $letterRequest->letter_number,
            'letter_title' => $letterRequest->service_type_label ?? 'Surat Pelayanan Kecamatan',
            'applicant_name' => $letterRequest->applicant_name,
            'applicant_nik' => $letterRequest->nik,
            'signer_name' => $camatName,
            'signer_position' => $tteJabatan,
            'signer_nip' => $camatNip,
            'work_unit' => $tteUnitKerja,
            'institution' => $tteInstansi,
            'signed_at' => $letterRequest->approved_at,
            'sha256_hash' => $realSha256Hash,
            'file_size' => $fileSize,
            'pdf_path' => $fileName,
            'verification_url' => $verificationUrl,
            'status' => 'valid',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
            'notes' => $adminNotes,
        ]);

        return $letterRequest;
    }
}
