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
        if (!Schema::hasTable('masyarakat')) {
            Schema::create('masyarakat', function (Blueprint $table) {
                $table->uuid('id_masyarakat')->primary();
                $table->foreignUuid('user_id')->unique()->constrained('users', 'id_user')->cascadeOnDelete();
                $table->char('nik', 16)->nullable()->unique();
                $table->string('foto_ktp')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masyarakat');
    }
};
