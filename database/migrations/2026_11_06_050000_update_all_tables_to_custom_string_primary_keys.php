<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // 1. Drop existing FK constraints from complaints & letter_requests to villages if they still point to id
            $fksToDrop = [
                ['complaints', 'complaints_village_id_foreign'],
                ['letter_requests', 'letter_requests_village_id_foreign'],
            ];

            // 2. Villages: Add id_village and map
            if (Schema::hasTable('villages')) {
                if (!Schema::hasColumn('villages', 'id_village')) {
                    foreach ($fksToDrop as [$tbl, $fkName]) {
                        $exists = DB::select("
                            SELECT CONSTRAINT_NAME 
                            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
                            WHERE TABLE_SCHEMA = DATABASE() 
                              AND TABLE_NAME = '{$tbl}' 
                              AND CONSTRAINT_NAME = '{$fkName}'
                        ");
                        if (!empty($exists)) {
                            DB::statement("ALTER TABLE `{$tbl}` DROP FOREIGN KEY `{$fkName}`;");
                        }
                    }

                    DB::statement("ALTER TABLE `villages` ADD COLUMN `id_village` CHAR(36) NULL FIRST;");

                    $villages = DB::table('villages')->get();
                    $villageMap = [];
                    foreach ($villages as $v) {
                        $uuid = (string) Str::uuid();
                        $oldId = $v->id ?? null;
                        if ($oldId) {
                            DB::table('villages')->where('id', $oldId)->update(['id_village' => $uuid]);
                            $villageMap[$oldId] = $uuid;
                        }
                    }

                    // Update village_id in complaints
                    if (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'village_id')) {
                        $colType = Schema::getColumnType('complaints', 'village_id');
                        if ($colType !== 'string') {
                            if (!Schema::hasColumn('complaints', 'new_village_id')) {
                                DB::statement("ALTER TABLE `complaints` ADD COLUMN `new_village_id` CHAR(36) NULL AFTER `village_id`;");
                            }
                            foreach ($villageMap as $oldId => $newUuid) {
                                DB::table('complaints')->where('village_id', $oldId)->update(['new_village_id' => $newUuid]);
                            }
                            DB::statement("ALTER TABLE `complaints` DROP COLUMN `village_id`;");
                            DB::statement("ALTER TABLE `complaints` CHANGE COLUMN `new_village_id` `village_id` CHAR(36) NULL;");
                        }
                    }

                    // Update village_id in letter_requests
                    if (Schema::hasTable('letter_requests') && Schema::hasColumn('letter_requests', 'village_id')) {
                        $colType = Schema::getColumnType('letter_requests', 'village_id');
                        if ($colType !== 'string') {
                            if (!Schema::hasColumn('letter_requests', 'new_village_id')) {
                                DB::statement("ALTER TABLE `letter_requests` ADD COLUMN `new_village_id` CHAR(36) NULL AFTER `village_id`;");
                            }
                            foreach ($villageMap as $oldId => $newUuid) {
                                DB::table('letter_requests')->where('village_id', $oldId)->update(['new_village_id' => $newUuid]);
                            }
                            DB::statement("ALTER TABLE `letter_requests` DROP COLUMN `village_id`;");
                            DB::statement("ALTER TABLE `letter_requests` CHANGE COLUMN `new_village_id` `village_id` CHAR(36) NULL;");
                        }
                    }

                    // Finalize villages table: drop id, set id_village as PK
                    if (Schema::hasColumn('villages', 'id')) {
                        $colInfo = DB::select("SHOW COLUMNS FROM `villages` WHERE Field = 'id'");
                        if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                            DB::statement("ALTER TABLE `villages` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                        }
                        $keys = DB::select("SHOW KEYS FROM `villages` WHERE Key_name = 'PRIMARY'");
                        if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                            DB::statement("ALTER TABLE `villages` DROP PRIMARY KEY;");
                        }
                        DB::statement("ALTER TABLE `villages` MODIFY `id_village` CHAR(36) NOT NULL;");
                        $primaryKeys = DB::select("SHOW KEYS FROM `villages` WHERE Key_name = 'PRIMARY'");
                        if (empty($primaryKeys)) {
                            DB::statement("ALTER TABLE `villages` ADD PRIMARY KEY (`id_village`);");
                        }
                        DB::statement("ALTER TABLE `villages` DROP COLUMN `id`;");
                    }
                }
            }

            // Ensure FKs to villages.id_village are present
            if (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'village_id')) {
                $hasComplaintFk = DB::select("
                    SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'complaints' AND CONSTRAINT_NAME = 'complaints_village_id_foreign'
                ");
                if (empty($hasComplaintFk)) {
                    DB::statement("ALTER TABLE `complaints` ADD CONSTRAINT `complaints_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id_village`) ON DELETE CASCADE;");
                }
            }

            if (Schema::hasTable('letter_requests') && Schema::hasColumn('letter_requests', 'village_id')) {
                $hasLetterFk = DB::select("
                    SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'letter_requests' AND CONSTRAINT_NAME = 'letter_requests_village_id_foreign'
                ");
                if (empty($hasLetterFk)) {
                    DB::statement("ALTER TABLE `letter_requests` ADD CONSTRAINT `letter_requests_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id_village`) ON DELETE CASCADE;");
                }
            }

            // 3. Posts: id -> id_post
            if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'id')) {
                if (!Schema::hasColumn('posts', 'id_post')) {
                    DB::statement("ALTER TABLE `posts` ADD COLUMN `id_post` CHAR(36) NULL FIRST;");
                }
                $posts = DB::table('posts')->get();
                foreach ($posts as $p) {
                    if (empty($p->id_post)) {
                        DB::table('posts')->where('id', $p->id)->update(['id_post' => (string) Str::uuid()]);
                    }
                }
                $colInfo = DB::select("SHOW COLUMNS FROM `posts` WHERE Field = 'id'");
                if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                    DB::statement("ALTER TABLE `posts` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                }
                $keys = DB::select("SHOW KEYS FROM `posts` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                    DB::statement("ALTER TABLE `posts` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `posts` MODIFY `id_post` CHAR(36) NOT NULL;");
                $primaryKeys = DB::select("SHOW KEYS FROM `posts` WHERE Key_name = 'PRIMARY'");
                if (empty($primaryKeys)) {
                    DB::statement("ALTER TABLE `posts` ADD PRIMARY KEY (`id_post`);");
                }
                DB::statement("ALTER TABLE `posts` DROP COLUMN `id`;");
            }

            // 4. Letter Requests: id -> id_letter_request
            if (Schema::hasTable('letter_requests') && Schema::hasColumn('letter_requests', 'id')) {
                if (!Schema::hasColumn('letter_requests', 'id_letter_request')) {
                    DB::statement("ALTER TABLE `letter_requests` ADD COLUMN `id_letter_request` CHAR(36) NULL FIRST;");
                }
                $letters = DB::table('letter_requests')->get();
                foreach ($letters as $l) {
                    if (empty($l->id_letter_request)) {
                        DB::table('letter_requests')->where('id', $l->id)->update(['id_letter_request' => (string) Str::uuid()]);
                    }
                }
                $colInfo = DB::select("SHOW COLUMNS FROM `letter_requests` WHERE Field = 'id'");
                if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                    DB::statement("ALTER TABLE `letter_requests` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                }
                $keys = DB::select("SHOW KEYS FROM `letter_requests` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                    DB::statement("ALTER TABLE `letter_requests` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `letter_requests` MODIFY `id_letter_request` CHAR(36) NOT NULL;");
                $primaryKeys = DB::select("SHOW KEYS FROM `letter_requests` WHERE Key_name = 'PRIMARY'");
                if (empty($primaryKeys)) {
                    DB::statement("ALTER TABLE `letter_requests` ADD PRIMARY KEY (`id_letter_request`);");
                }
                DB::statement("ALTER TABLE `letter_requests` DROP COLUMN `id`;");
            }

            // 5. Complaints: id -> id_complaint
            if (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'id')) {
                if (!Schema::hasColumn('complaints', 'id_complaint')) {
                    DB::statement("ALTER TABLE `complaints` ADD COLUMN `id_complaint` CHAR(36) NULL FIRST;");
                }
                $complaints = DB::table('complaints')->get();
                foreach ($complaints as $c) {
                    if (empty($c->id_complaint)) {
                        DB::table('complaints')->where('id', $c->id)->update(['id_complaint' => (string) Str::uuid()]);
                    }
                }
                $colInfo = DB::select("SHOW COLUMNS FROM `complaints` WHERE Field = 'id'");
                if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                    DB::statement("ALTER TABLE `complaints` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                }
                $keys = DB::select("SHOW KEYS FROM `complaints` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                    DB::statement("ALTER TABLE `complaints` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `complaints` MODIFY `id_complaint` CHAR(36) NOT NULL;");
                $primaryKeys = DB::select("SHOW KEYS FROM `complaints` WHERE Key_name = 'PRIMARY'");
                if (empty($primaryKeys)) {
                    DB::statement("ALTER TABLE `complaints` ADD PRIMARY KEY (`id_complaint`);");
                }
                DB::statement("ALTER TABLE `complaints` DROP COLUMN `id`;");
            }

            // 6. Profiles: id -> id_profile
            if (Schema::hasTable('profiles') && Schema::hasColumn('profiles', 'id')) {
                if (!Schema::hasColumn('profiles', 'id_profile')) {
                    DB::statement("ALTER TABLE `profiles` ADD COLUMN `id_profile` CHAR(36) NULL FIRST;");
                }
                $profiles = DB::table('profiles')->get();
                foreach ($profiles as $pr) {
                    if (empty($pr->id_profile)) {
                        DB::table('profiles')->where('id', $pr->id)->update(['id_profile' => (string) Str::uuid()]);
                    }
                }
                $colInfo = DB::select("SHOW COLUMNS FROM `profiles` WHERE Field = 'id'");
                if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                    DB::statement("ALTER TABLE `profiles` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                }
                $keys = DB::select("SHOW KEYS FROM `profiles` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                    DB::statement("ALTER TABLE `profiles` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `profiles` MODIFY `id_profile` CHAR(36) NOT NULL;");
                $primaryKeys = DB::select("SHOW KEYS FROM `profiles` WHERE Key_name = 'PRIMARY'");
                if (empty($primaryKeys)) {
                    DB::statement("ALTER TABLE `profiles` ADD PRIMARY KEY (`id_profile`);");
                }
                DB::statement("ALTER TABLE `profiles` DROP COLUMN `id`;");
            }

            // 7. Activity Logs: id -> id_activity_log
            if (Schema::hasTable('activity_logs') && Schema::hasColumn('activity_logs', 'id')) {
                if (!Schema::hasColumn('activity_logs', 'id_activity_log')) {
                    DB::statement("ALTER TABLE `activity_logs` ADD COLUMN `id_activity_log` CHAR(36) NULL FIRST;");
                }
                $logs = DB::table('activity_logs')->get();
                foreach ($logs as $al) {
                    if (empty($al->id_activity_log)) {
                        DB::table('activity_logs')->where('id', $al->id)->update(['id_activity_log' => (string) Str::uuid()]);
                    }
                }
                $colInfo = DB::select("SHOW COLUMNS FROM `activity_logs` WHERE Field = 'id'");
                if (!empty($colInfo) && str_contains(strtolower($colInfo[0]->Extra ?? ''), 'auto_increment')) {
                    DB::statement("ALTER TABLE `activity_logs` MODIFY `id` BIGINT UNSIGNED NOT NULL;");
                }
                $keys = DB::select("SHOW KEYS FROM `activity_logs` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id') {
                    DB::statement("ALTER TABLE `activity_logs` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `activity_logs` MODIFY `id_activity_log` CHAR(36) NOT NULL;");
                $primaryKeys = DB::select("SHOW KEYS FROM `activity_logs` WHERE Key_name = 'PRIMARY'");
                if (empty($primaryKeys)) {
                    DB::statement("ALTER TABLE `activity_logs` ADD PRIMARY KEY (`id_activity_log`);");
                }
                DB::statement("ALTER TABLE `activity_logs` DROP COLUMN `id`;");
            }

            // 8. Pesan Kontak: id_pesan -> id_pesan_kontak
            if (Schema::hasTable('pesan_kontak') && Schema::hasColumn('pesan_kontak', 'id_pesan')) {
                $keys = DB::select("SHOW KEYS FROM `pesan_kontak` WHERE Key_name = 'PRIMARY'");
                if (!empty($keys) && ($keys[0]->Column_name ?? '') === 'id_pesan') {
                    DB::statement("ALTER TABLE `pesan_kontak` DROP PRIMARY KEY;");
                }
                DB::statement("ALTER TABLE `pesan_kontak` CHANGE COLUMN `id_pesan` `id_pesan_kontak` CHAR(36) NOT NULL;");
                DB::statement("ALTER TABLE `pesan_kontak` ADD PRIMARY KEY (`id_pesan_kontak`);");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Architectural upgrade
    }
};
