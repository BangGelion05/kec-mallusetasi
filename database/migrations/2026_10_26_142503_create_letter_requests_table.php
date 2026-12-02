<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->uuid('id_letter_request')->primary();
            $table->string('tracking_code')->unique();
            $table->enum('service_type', [
                'rekomendasi_nikah',
                'dispensasi_nikah',
                'izin_fasilitas_umum',
                'legalisasi_umum',
            ]);
            $table->string('sub_type_note')->nullable();
            $table->string('applicant_name');
            $table->string('nik', 16);
            $table->string('birth_place');
            $table->date('birth_date');
            $table->text('address');
            $table->foreignUuid('village_id')->constrained('villages', 'id_village')->cascadeOnDelete();
            $table->string('phone_number');
            $table->enum('status', ['pending', 'processing', 'completed', 'rejected'])->default('pending');
            $table->string('letter_number')->nullable();
            $table->string('pdf_file_path')->nullable();
            $table->string('tte_hash')->unique()->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_requests');
    }
};
