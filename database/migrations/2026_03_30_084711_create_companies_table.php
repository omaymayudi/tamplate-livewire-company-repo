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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
 
            // ── Info Dasar ────────────────────────────────
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->string('code')->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable()->default('Indonesia');
            $table->string('postal_code')->nullable();
 
            // ── Logo & Favicon ────────────────────────────
            $table->string('logo')->nullable();
            $table->string('logo_dark')->nullable();   // logo versi dark mode
            $table->string('favicon')->nullable();
 
            // ── Social Media ──────────────────────────────
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('github')->nullable();
 
            // ── Business Hours ────────────────────────────
            $table->string('open_days')->nullable();         // e.g. "Senin - Jumat"
            $table->string('open_hours')->nullable();        // e.g. "08:00 - 17:00"
            $table->boolean('is_open_weekend')->default(false);
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
