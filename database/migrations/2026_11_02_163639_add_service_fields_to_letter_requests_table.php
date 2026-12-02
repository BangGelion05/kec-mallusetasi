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
            // Kolom Khusus Rekomendasi Nikah
            $table->string('religion')->nullable()->after('birth_date');
            $table->string('job')->nullable()->after('religion');
            $table->string('marriage_location')->nullable()->after('address');

            // Kolom Khusus Izin Penggunaan Fasilitas Umum
            $table->string('facility_type')->nullable()->after('marriage_location');
            $table->string('usage_date')->nullable()->after('facility_type');
            $table->string('usage_time')->nullable()->after('usage_date');
            $table->string('facility_location')->nullable()->after('usage_time');
            $table->text('purpose_description')->nullable()->after('facility_location');

            // JSON cadangan untuk payload lengkap
            $table->json('form_data')->nullable()->after('purpose_description');

            // Buat kolom umum menjadi nullable agar fleksibel untuk izin fasilitas
            $table->string('nik', 16)->nullable()->change();
            $table->string('birth_place')->nullable()->change();
            $table->date('birth_date')->nullable()->change();
            $table->text('address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->dropColumn([
                'religion',
                'job',
                'marriage_location',
                'facility_type',
                'usage_date',
                'usage_time',
                'facility_location',
                'purpose_description',
                'form_data',
            ]);
        });
    }
};
