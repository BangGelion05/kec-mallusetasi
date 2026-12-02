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
            if (!Schema::hasColumn('posts', 'gambar_pendukung')) {
                $table->json('gambar_pendukung')->nullable()->after('thumbnail');
            }
        });

        Schema::table('berita', function (Blueprint $table) {
            if (!Schema::hasColumn('berita', 'gambar_pendukung')) {
                $table->json('gambar_pendukung')->nullable()->after('gambar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'gambar_pendukung')) {
                $table->dropColumn('gambar_pendukung');
            }
        });

        Schema::table('berita', function (Blueprint $table) {
            if (Schema::hasColumn('berita', 'gambar_pendukung')) {
                $table->dropColumn('gambar_pendukung');
            }
        });
    }
};
