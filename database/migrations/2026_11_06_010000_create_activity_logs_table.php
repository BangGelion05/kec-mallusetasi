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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->uuid('id_activity_log')->primary();
            $table->string('user_id', 36)->nullable();
            $table->string('user_name', 150)->default('Sistem');
            $table->string('user_role', 50)->default('Admin');
            $table->string('module', 100)->default('Umum');
            $table->string('action', 100)->default('Aktivitas');
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->string('status', 30)->default('Sukses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

