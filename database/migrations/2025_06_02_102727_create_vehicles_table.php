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
            $table->string('slug')->unique()->nullable();
            $table->string('short_description');
            $table->longText('description');
            $table->string('seat');
            $table->float('price')->default(500);
            $table->string('wheel_drive');
            $table->string('fuel_type')->nullable();
            $table->boolean('ac')->default(0);
            $table->boolean('bluetooth')->default(0);
            $table->boolean('usb')->default(0);
            $table->boolean('gps')->default(0);
            $table->boolean('power_door_lock')->default(0);
            $table->boolean('suv')->default(0);
            $table->json('location_range')->nullable();
            $table->float('rating')->default(0);
            $table->string('transmission');
            $table->json('pictures');
            $table->string('status');
            $table->json('tags')->nullable();
            $table->json('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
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
