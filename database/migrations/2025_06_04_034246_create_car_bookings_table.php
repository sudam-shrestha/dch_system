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
        Schema::create('car_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_full_name')->nullable();
            $table->foreignId('passenger_id')->nullable()->constrained('passengers');
            $table->foreignId('car_owner_id')->nullable()->constrained('car_owners');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles');
            $table->date('date')->nullable();
            $table->time('departure_time');
            $table->string('from');
            $table->string('to');
            $table->foreignId('vehicle_type_id')->constrained('vehicle_types');
            $table->integer('passenger_count');
            $table->integer('bag_luggage_count')->nullable();
            $table->integer('estimated_amount')->nullable();
            $table->integer('final_amount')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_bookings');
    }
};
