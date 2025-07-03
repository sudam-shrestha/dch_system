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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_owner_id')->nullable()->constrained('car_owners');
            $table->foreignId('vehicle_type_id')->nullable()->constrained('vehicle_types');
            $table->string('name');
            $table->string('short_description');
            $table->longText('description');
            $table->string('seat');
            $table->string('wheel_drive');
            $table->json('location_range')->nullable();
            $table->float('rating')->default(0);
            $table->string('transmission');
            $table->json('pictures');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
