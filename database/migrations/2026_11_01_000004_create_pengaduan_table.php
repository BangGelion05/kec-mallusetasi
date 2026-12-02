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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->uuid('id_pengaduan')->primary();
            $table->foreignUuid('masyarakat_id')->constrained('masyarakat', 'id_masyarakat')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->text('isi');
            $table->string('lokasi_kejadian', 255);
            $table->date('tanggal_pengaduan');
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->text('tanggapan')->nullable();
            $table->string('lampiran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
