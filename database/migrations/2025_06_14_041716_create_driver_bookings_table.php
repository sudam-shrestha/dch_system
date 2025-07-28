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
        Schema::create('driver_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers');
            $table->foreignId('passenger_id')->constrained('passengers');
            $table->date('date');
            $table->time('departure_time');
            $table->time('finish_time')->nullable();
            $table->string('from');
            $table->string('to');
            $table->string('payment_type');
            $table->string('booking_type');
             $table->integer('estimated_amount')->nullable();
            $table->integer('amount')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_bookings');
    }
};
