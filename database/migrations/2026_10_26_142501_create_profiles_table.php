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
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id_profile')->primary();
            $table->longText('history');
            $table->text('vision');
            $table->longText('mission');
            $table->integer('total_population')->default(0);
            $table->integer('male_population')->default(0);
            $table->integer('female_population')->default(0);
            $table->integer('total_families')->default(0);
            $table->decimal('area_size', 8, 2)->default(0.00);
            $table->string('camat_name');
            $table->string('camat_nip');
            $table->string('sekcam_name')->nullable();
            $table->text('sambutan_camat')->nullable();
            $table->text('vision_description')->nullable();
            $table->json('officials')->nullable();
            $table->longText('tte_signature_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
