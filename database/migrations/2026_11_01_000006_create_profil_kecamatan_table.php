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
        Schema::create('profil_kecamatan', function (Blueprint $table) {
            $table->uuid('id_profil_kecamatan')->primary();
            $table->foreignUuid('admin_id')->nullable()->constrained('admin', 'id_admin')->nullOnDelete();
            
            // Profil Camat
            $table->string('nama_camat')->default('Nama Camat Mallusetasi');
            $table->string('nip_camat', 50)->nullable();
            $table->string('foto_camat')->nullable();
            $table->text('sambutan_camat')->nullable();
            
            // Narasi Profil
            $table->longText('sejarah');
            $table->longText('visi_misi');
            $table->json('misi')->nullable(); // Poin-poin langkah nyata untuk masyarakat
            
            // Statistik Wilayah & Kependudukan (Sesuai Dashboard Profil)
            $table->integer('total_penduduk')->default(25670);
            $table->integer('total_kk')->default(7420);
            $table->integer('jumlah_laki_laki')->default(12890);
            $table->integer('jumlah_perempuan')->default(12780);
            $table->decimal('luas_wilayah', 8, 2)->default(216.50); // km2
            $table->integer('jumlah_desa_kelurahan')->default(8);
            
            // Kontak & Lokasi Kantor
            $table->text('alamat');
            $table->string('kontak', 100);
            $table->string('email', 100)->nullable();
            $table->string('jam_pelayanan', 100)->default('Senin - Jumat (08.00 - 15.30 WITA)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_kecamatan');
    }
};
