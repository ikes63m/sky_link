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
        Schema::create('passenger_manifests', function (Blueprint $table) {
            $table->uuid('passenger_manifest_id')->primary();
            $table->uuid('flight_id');
            $table->string('ticket_number', 20)->unique();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('seat_number', 5)->nullable();
            $table->timestamp('check_in_time')->nullable();
            $table->enum('security_status', ['Not Cleared', 'Cleared', 'Pre-Check']);
            $table->string('baggage_tag_number', 20)->nullable();
            $table->uuid('connection_flight_id')->nullable();
            $table->boolean('is_tight_connection')->default(false);
            $table->timestamps();
            
            $table->foreign('flight_id')->references('flight_id')->on('flights')->onDelete('cascade');
            $table->foreign('connection_flight_id')->references('flight_id')->on('flights')->onDelete('set null');
            $table->index('ticket_number');
            $table->index('is_tight_connection');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passenger_manifests');
    }
};
