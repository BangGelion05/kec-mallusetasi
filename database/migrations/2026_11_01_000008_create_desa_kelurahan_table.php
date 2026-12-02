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
        Schema::create('desa_kelurahan', function (Blueprint $table) {
            $table->uuid('id_desa_kelurahan')->primary();
            $table->string('nama', 100);
            $table->enum('status_administratif', ['Kelurahan', 'Desa'])->default('Desa');
            $table->integer('estimasi_penduduk')->default(0);
            $table->integer('jumlah_kk')->nullable();
            $table->string('nama_pimpinan', 150)->nullable();
            $table->decimal('luas_wilayah', 8, 2)->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desa_kelurahan');
    }
};

