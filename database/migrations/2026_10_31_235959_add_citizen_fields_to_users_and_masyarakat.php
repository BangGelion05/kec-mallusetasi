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
        // 1. Lengkapi kolom pada tabel users jika belum ada
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'id_user')) {
                $table->uuid('id_user')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'nama')) {
                $table->string('nama', 150)->nullable();
            }
            if (!Schema::hasColumn('users', 'alamat_email')) {
                $table->string('alamat_email', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('masyarakat');
            }
            if (!Schema::hasColumn('users', 'no_wa')) {
                $table->string('no_wa', 20)->nullable();
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable();
            }
            if (!Schema::hasColumn('users', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable();
            }
            if (!Schema::hasColumn('users', 'agama')) {
                $table->string('agama', 50)->nullable();
            }
            if (!Schema::hasColumn('users', 'pekerjaan')) {
                $table->string('pekerjaan', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'desa_kelurahan')) {
                $table->string('desa_kelurahan', 100)->nullable();
            }
        });

        // 2. Sinkronkan data baris users yang sudah ada
        $existingUsers = DB::table('users')->get();
        foreach ($existingUsers as $u) {
            $updates = [];
            if (isset($u->id_user) && empty($u->id_user)) {
                $updates['id_user'] = (string) Str::uuid();
            }
            if (isset($u->nama) && empty($u->nama) && !empty($u->name)) {
                $updates['nama'] = $u->name;
            }
            if (isset($u->alamat_email) && empty($u->alamat_email) && !empty($u->email)) {
                $updates['alamat_email'] = $u->email;
            }
            if (isset($u->role) && ($u->email === 'admin@mallusetasi.go.id' || str_contains(strtolower($u->name ?? ''), 'admin'))) {
                $updates['role'] = 'admin';
            }
            if (!empty($updates)) {
                $identifierCol = isset($u->id) ? 'id' : 'id_user';
                $identifierVal = $u->{$identifierCol};
                DB::table('users')->where($identifierCol, $identifierVal)->update($updates);
            }
        }

        // 3. Pastikan tabel masyarakat ada dan memiliki status_verifikasi
        if (!Schema::hasTable('masyarakat')) {
            Schema::create('masyarakat', function (Blueprint $table) {
                $table->uuid('id_masyarakat')->primary();
                $table->string('user_id', 64)->index();
                $table->char('nik', 16)->unique();
                $table->string('foto_ktp')->nullable();
                $table->string('status_verifikasi', 30)->default('perlu_validasi');
                $table->timestamp('verified_at')->nullable();
                $table->text('catatan_verifikasi')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('masyarakat', function (Blueprint $table) {
                if (!Schema::hasColumn('masyarakat', 'status_verifikasi')) {
                    $table->string('status_verifikasi', 30)->default('perlu_validasi')->after('foto_ktp');
                }
                if (!Schema::hasColumn('masyarakat', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('status_verifikasi');
                }
                if (!Schema::hasColumn('masyarakat', 'catatan_verifikasi')) {
                    $table->text('catatan_verifikasi')->nullable()->after('verified_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('masyarakat')) {
            Schema::table('masyarakat', function (Blueprint $table) {
                if (Schema::hasColumn('masyarakat', 'status_verifikasi')) {
                    $table->dropColumn(['status_verifikasi', 'verified_at', 'catatan_verifikasi']);
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $cols = ['id_user', 'nama', 'alamat_email', 'role', 'no_wa', 'alamat', 'tempat_lahir', 'tanggal_lahir', 'agama', 'pekerjaan', 'desa_kelurahan'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
