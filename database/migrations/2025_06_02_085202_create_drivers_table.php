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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('driving_licence')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('experience')->nullable();
            $table->string('age')->nullable();
            $table->float('rating')->default(0);
            $table->float('price')->default(500);
             $table->foreignId('vehicle_type_id')->nullable()->constrained('vehicle_types');
            $table->json('language')->nullable();
            $table->string('status')->default('inactive');
            $table->boolean('due')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
