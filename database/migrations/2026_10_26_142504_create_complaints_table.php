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
        Schema::create('complaints', function (Blueprint $table) {
            $table->uuid('id_complaint')->primary();
            $table->string('ticket_number')->unique();
            $table->string('sender_name');
            $table->foreignUuid('village_id')->constrained('villages', 'id_village')->cascadeOnDelete();
            $table->text('review_content');
            $table->string('evidence_photo')->nullable();
            $table->enum('status', ['unread', 'read', 'followed_up'])->default('unread');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
