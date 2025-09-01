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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('sub_title')->nullable();
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->string('vision_title')->nullable();
            $table->longText('vision_description')->nullable();
            $table->integer('years_of_services')->nullable();
            $table->integer('secure_percent')->nullable();
            $table->integer('postive_reviews_count')->nullable();
            $table->integer('riders_count')->nullable();
            $table->string('CEO_image')->nullable();
            $table->string('CEO_name')->nullable();
            $table->string('CEO_title')->nullable();
            $table->json('CEO_quotes')->nullable();
          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
