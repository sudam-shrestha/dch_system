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
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->json('hero_images')->nullable();
            $table->string('why_us_title')->nullable();
            $table->text('why_us_subtitle')->nullable();
            $table->json('why_us_images')->nullable();
            $table->string('register_cta_title')->nullable();
            $table->text('register_cta_description')->nullable();
            $table->string('rehgister_cta_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
