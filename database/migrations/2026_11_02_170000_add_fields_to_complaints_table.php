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
        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'phone')) {
                $table->string('phone', 30)->nullable()->after('sender_name');
            }
            if (!Schema::hasColumn('complaints', 'category')) {
                $table->string('category', 100)->nullable()->after('village_id');
            }
            if (!Schema::hasColumn('complaints', 'location')) {
                $table->string('location', 255)->nullable()->after('category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['phone', 'category', 'location']);
        });
    }
};

