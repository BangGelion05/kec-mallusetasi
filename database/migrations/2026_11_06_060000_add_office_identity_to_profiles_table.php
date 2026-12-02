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
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'office_name')) {
                $table->string('office_name')->nullable()->after('id_profile');
            }
            if (!Schema::hasColumn('profiles', 'office_tagline')) {
                $table->string('office_tagline')->nullable()->after('office_name');
            }
            if (!Schema::hasColumn('profiles', 'administrative_area')) {
                $table->string('administrative_area')->nullable()->after('office_tagline');
            }
            if (!Schema::hasColumn('profiles', 'office_address')) {
                $table->text('office_address')->nullable()->after('administrative_area');
            }
            if (!Schema::hasColumn('profiles', 'office_phone')) {
                $table->string('office_phone')->nullable()->after('office_address');
            }
            if (!Schema::hasColumn('profiles', 'office_email')) {
                $table->string('office_email')->nullable()->after('office_phone');
            }
            if (!Schema::hasColumn('profiles', 'camat_photo')) {
                $table->string('camat_photo')->nullable()->after('camat_nip');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $cols = ['office_name', 'office_tagline', 'administrative_area', 'office_address', 'office_phone', 'office_email', 'camat_photo'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('profiles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

