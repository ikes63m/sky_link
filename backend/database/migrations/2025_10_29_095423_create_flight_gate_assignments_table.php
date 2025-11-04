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
        Schema::create('flight_gate_assignments', function (Blueprint $table) {
            $table->uuid('assignment_id')->primary();
            $table->uuid('flight_id');
            $table->uuid('gate_id');
            $table->timestamp('assigned_start_time');
            $table->timestamp('assigned_end_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('reason_for_change', 100)->nullable();
            $table->uuid('assigned_by_employee_id');
            $table->timestamps();
            
            $table->foreign('flight_id')->references('flight_id')->on('flights')->onDelete('cascade');
            $table->foreign('gate_id')->references('gate_id')->on('gates')->onDelete('restrict');
            $table->foreign('assigned_by_employee_id')->references('employee_id')->on('employees')->onDelete('restrict');
            $table->index(['gate_id', 'assigned_start_time', 'assigned_end_time'], 'idx_gate_time');
            $table->index('is_active', 'idx_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_gate_assignments');
    }
};
