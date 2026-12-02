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
        Schema::create('berita', function (Blueprint $table) {
            $table->uuid('id_berita')->primary();
            $table->foreignUuid('admin_id')->nullable()->constrained('admin', 'id_admin')->nullOnDelete();
            $table->string('judul', 255);
            $table->string('slug', 255)->unique();
            $table->string('kategori', 100)->default('Pelayanan'); // Pelayanan, Pemerintahan, Masyarakat, Ekonomi, Sosial, Informasi
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->date('tanggal_kegiatan')->nullable();
            $table->date('tanggal_terbit');
            $table->string('lokasi_kegiatan')->nullable()->default('Kecamatan Mallusetasi, Kab. Barru');
            $table->string('penyelenggara')->nullable()->default('Kecamatan Mallusetasi');
            $table->string('sumber')->nullable()->default('Berita Kecamatan');
            $table->json('sorotan')->nullable(); // Poin-poin hal yang perlu disorot
            $table->json('rincian')->nullable(); // Tabel rincian pelaksanaan kegiatan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
