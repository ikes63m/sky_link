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
        Schema::create('aircraft', function (Blueprint $table) {
            $table->uuid('aircraft_id')->primary();
            $table->string('iata_code', 4);
            $table->string('model_name', 50);
            $table->integer('max_passenger_capacity');
            $table->integer('max_fuel_liters');
            $table->date('last_service_date');
            $table->timestamps();
            
            $table->index('iata_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft');
    }
};
