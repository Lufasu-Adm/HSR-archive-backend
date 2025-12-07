<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            
            // Info Dasar
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('rarity')->nullable();
            $table->string('element')->nullable();
            $table->string('role')->nullable();
            $table->string('image_url')->nullable();
            
            // JSON Data (Stats, Skill, Build, Tier)
            $table->jsonb('base_stats')->nullable();
            $table->jsonb('skills')->nullable();
            $table->jsonb('build_info')->nullable();
            $table->jsonb('tier_data')->nullable(); // Kolom Tier List

            // Waktu (Created At & Updated At) - CUKUP SATU KALI
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};