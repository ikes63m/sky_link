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
        Schema::create('security_incidents', function (Blueprint $table) {
            $table->uuid('incident_id')->primary();
            $table->uuid('flight_id')->nullable();
            $table->uuid('gate_id')->nullable();
            $table->enum('incident_type', ['Dwell Time Alert', 'Unattended Item', 'Access Breach', 'Screening Anomaly']);
            $table->text('description');
            $table->enum('severity', ['Low', 'Medium', 'High', 'Critical']);
            $table->timestamp('reported_time')->useCurrent();
            $table->enum('resolution_status', ['New', 'Investigating', 'Resolved', 'Closed'])->default('New');
            $table->uuid('dispatched_employee_id')->nullable();
            $table->text('resolution_details')->nullable();
            $table->string('retained_data_link', 255)->nullable();
            $table->timestamps();
            
            $table->foreign('flight_id')->references('flight_id')->on('flights')->onDelete('set null');
            $table->foreign('gate_id')->references('gate_id')->on('gates')->onDelete('set null');
            $table->foreign('dispatched_employee_id')->references('employee_id')->on('employees')->onDelete('set null');
            $table->index('incident_type');
            $table->index('severity');
            $table->index('resolution_status');
            $table->index('reported_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_incidents');
    }
};
