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
        Schema::create('flights', function (Blueprint $table) {
            $table->uuid('flight_id')->primary();
            $table->uuid('aircraft_id');
            $table->string('airline_code', 3);
            $table->string('flight_number', 10);
            $table->string('origin_airport_iata', 3);
            $table->string('destination_airport_iata', 3);
            $table->timestamp('scheduled_departure');
            $table->timestamp('actual_arrival')->nullable();
            $table->enum('status', ['Scheduled', 'Airborne', 'Landed', 'Delayed', 'Canceled']);
            $table->integer('current_passenger_count')->default(0);
            $table->timestamps();
            
            $table->foreign('aircraft_id')->references('aircraft_id')->on('aircraft')->onDelete('restrict');
            $table->index('flight_number');
            $table->index('status');
            $table->index('scheduled_departure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
