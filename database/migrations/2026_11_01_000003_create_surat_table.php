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
        Schema::create('surat', function (Blueprint $table) {
            $table->uuid('id_surat')->primary();
            $table->foreignUuid('masyarakat_id')->constrained('masyarakat', 'id_masyarakat')->cascadeOnDelete();
            $table->string('jenis_surat', 100);
            $table->text('keperluan');
            $table->date('tanggal_pengajuan');
            $table->enum('status', ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak', 'Selesai'])->default('Menunggu');
            $table->string('file_hasil')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
