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
        Schema::create('gemini_ais', function (Blueprint $table) {
            $table->id();
            $table->string('gemini_api_key')->nullable();
            $table->string('gemini_base_url')->nullable();
            $table->string('request_timeout')->default(30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gemini_ais');
    }
};
