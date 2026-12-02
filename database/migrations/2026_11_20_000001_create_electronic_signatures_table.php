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
        Schema::create('electronic_signatures', function (Blueprint $table) {
            $table->uuid('id_signature')->primary();
            $table->string('tte_id', 50)->unique();
            $table->uuid('letter_request_id')->nullable()->index();
            $table->string('letter_number', 150);
            $table->string('letter_title', 255);
            $table->string('applicant_name', 150)->nullable();
            $table->string('applicant_nik', 20)->nullable();
            $table->string('signer_name', 150)->default('Cakke, S.Kom');
            $table->string('signer_position', 150)->default('Camat Mallusetasi');
            $table->string('signer_nip', 50)->default('198105142006041014');
            $table->string('work_unit', 150)->default('Kecamatan Mallusetasi');
            $table->string('institution', 150)->default('Pemerintah Kabupaten Barru');
            $table->dateTime('signed_at');
            $table->string('sha256_hash', 64)->index();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('pdf_path', 255)->nullable();
            $table->string('original_pdf_path', 255)->nullable();
            $table->text('verification_url')->nullable();
            $table->string('status', 30)->default('valid');
            $table->dateTime('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->string('certification_authority', 150)->default('Pemerintah Kabupaten Barru');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('letter_request_id')
                ->references('id_letter_request')
                ->on('letter_requests')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('electronic_signatures');
    }
};
