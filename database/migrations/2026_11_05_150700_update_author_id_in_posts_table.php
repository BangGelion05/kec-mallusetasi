<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            try {
                DB::statement('ALTER TABLE posts DROP FOREIGN KEY posts_author_id_foreign');
            } catch (\Throwable $e) {
                // Ignore if foreign key was already dropped
            }
            DB::statement('ALTER TABLE posts MODIFY author_id VARCHAR(64) NULL');
        } else {
            Schema::table('posts', function (Blueprint $table) {
                $table->string('author_id', 64)->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};

