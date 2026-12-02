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
        Schema::create('layanan', function (Blueprint $table) {
            $table->uuid('id_layanan')->primary();
            $table->string('nama_layanan', 150);
            $table->string('slug', 150)->unique();
            $table->text('deskripsi');
            $table->string('ikon', 100)->default('fa-solid fa-layer-group');
            $table->string('kategori', 100)->nullable();
            $table->string('tautan', 255)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};

