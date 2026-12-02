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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'rt')) {
                $table->string('rt', 10)->nullable()->after('desa_kelurahan');
            }
            if (!Schema::hasColumn('users', 'rw')) {
                $table->string('rw', 10)->nullable()->after('rt');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'rw')) {
                $table->dropColumn('rw');
            }
            if (Schema::hasColumn('users', 'rt')) {
                $table->dropColumn('rt');
            }
        });
    }
};
