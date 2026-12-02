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
        Schema::table('letter_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('letter_requests', 'user_id')) {
                $table->char('user_id', 36)->nullable()->index();
            }
        });

        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'user_id')) {
                $table->char('user_id', 36)->nullable()->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            if (Schema::hasColumn('letter_requests', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });

        Schema::table('complaints', function (Blueprint $table) {
            if (Schema::hasColumn('complaints', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};

