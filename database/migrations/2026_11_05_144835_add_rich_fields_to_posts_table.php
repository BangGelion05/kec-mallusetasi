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
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'ringkasan')) {
                $table->text('ringkasan')->nullable()->after('category');
            }
            if (!Schema::hasColumn('posts', 'tanggal_kegiatan')) {
                $table->date('tanggal_kegiatan')->nullable()->after('thumbnail');
            }
            if (!Schema::hasColumn('posts', 'lokasi_kegiatan')) {
                $table->string('lokasi_kegiatan')->nullable()->default('Kecamatan Mallusetasi, Kab. Barru')->after('tanggal_kegiatan');
            }
            if (!Schema::hasColumn('posts', 'penyelenggara')) {
                $table->string('penyelenggara')->nullable()->default('Pemerintah Kecamatan Mallusetasi')->after('lokasi_kegiatan');
            }
            if (!Schema::hasColumn('posts', 'sumber')) {
                $table->string('sumber')->nullable()->default('Berita Resmi Kecamatan')->after('penyelenggara');
            }
            if (!Schema::hasColumn('posts', 'sorotan')) {
                $table->json('sorotan')->nullable()->after('sumber'); // List: poin-poin penting kegiatan
            }
            if (!Schema::hasColumn('posts', 'rincian')) {
                $table->json('rincian')->nullable()->after('sorotan'); // Tabel: rincian pelaksanaan kegiatan
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $cols = ['ringkasan', 'tanggal_kegiatan', 'lokasi_kegiatan', 'penyelenggara', 'sumber', 'sorotan', 'rincian'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('posts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
