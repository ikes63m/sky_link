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
        Schema::create('gate_maintenance_windows', function (Blueprint $table) {
            $table->uuid('maintenance_id')->primary();
            $table->uuid('gate_id');
            $table->uuid('reported_by_employee_id');
            $table->string('reason', 255);
            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();
            $table->timestamps();
            
            $table->foreign('gate_id')->references('gate_id')->on('gates')->onDelete('cascade');
            $table->foreign('reported_by_employee_id')->references('employee_id')->on('employees')->onDelete('restrict');
            $table->index(['gate_id', 'start_time', 'end_time'], 'idx_gate_maint_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_maintenance_windows');
    }
};
