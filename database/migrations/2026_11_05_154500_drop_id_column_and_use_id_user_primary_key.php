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
        $driver = DB::getDriverName();

        // 1. Perbarui kolom user_id di tabel sessions agar mendukung UUID string
        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `sessions` MODIFY `user_id` VARCHAR(64) NULL;");
            } else {
                Schema::table('sessions', function (Blueprint $table) {
                    $table->string('user_id', 64)->nullable()->change();
                });
            }
        }

        // 2. Hapus kolom id di tabel users dan pastikan id_user menjadi Primary Key
        if (Schema::hasTable('users')) {
            if (Schema::hasColumn('users', 'id')) {
                if ($driver === 'mysql') {
                    // Cek apakah id masih auto increment
                    $colInfo = DB::select("SHOW COLUMNS FROM `users` WHERE Field = 'id'");
                    if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                        DB::statement("ALTER TABLE `users` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                    }

                    // Cek apakah id masih primary key
                    $keys = DB::select("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'");
                    if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                        DB::statement("ALTER TABLE `users` DROP PRIMARY KEY;");
                    }

                    // Pastikan id_user NOT NULL
                    DB::statement("ALTER TABLE `users` MODIFY `id_user` CHAR(36) NOT NULL;");

                    // Jadikan id_user sebagai Primary Key jika belum
                    $primaryKeys = DB::select("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'");
                    if (empty($primaryKeys)) {
                        DB::statement("ALTER TABLE `users` ADD PRIMARY KEY (`id_user`);");
                    }

                    // Hapus kolom id
                    DB::statement("ALTER TABLE `users` DROP COLUMN `id`;");
                } else {
                    // SQLite / fallback
                    Schema::table('users', function (Blueprint $table) {
                        $table->dropColumn('id');
                    });
                }
            } else {
                // Kolom id sudah terhapus, pastikan id_user adalah Primary Key
                if ($driver === 'mysql') {
                    DB::statement("ALTER TABLE `users` MODIFY `id_user` CHAR(36) NOT NULL;");
                    $primaryKeys = DB::select("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'");
                    if (empty($primaryKeys)) {
                        DB::statement("ALTER TABLE `users` ADD PRIMARY KEY (`id_user`);");
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'id')) {
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `users` ADD COLUMN `id` BIGINT UNSIGNED NULL FIRST;");
            } else {
                Schema::table('users', function (Blueprint $table) {
                    $table->unsignedBigInteger('id')->nullable();
                });
            }
        }
    }
};

