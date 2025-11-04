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
        Schema::create('gates', function (Blueprint $table) {
            $table->uuid('gate_id')->primary();
            $table->string('terminal_code', 5);
            $table->string('gate_number', 10);
            $table->enum('max_aircraft_size', ['Small', 'Medium', 'Large']);
            $table->boolean('is_operational')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['terminal_code', 'gate_number']);
            $table->index('is_operational');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gates');
    }
};
