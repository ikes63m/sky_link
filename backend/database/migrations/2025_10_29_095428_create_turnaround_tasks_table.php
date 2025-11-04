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
        Schema::create('turnaround_tasks', function (Blueprint $table) {
            $table->uuid('task_id')->primary();
            $table->uuid('assignment_id');
            $table->enum('task_type', ['Fueling', 'Catering', 'Baggage_Load', 'Baggage_Unload', 'Cleaning']);
            $table->string('description', 150)->nullable();
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Delayed']);
            $table->timestamp('scheduled_start');
            $table->timestamp('actual_start')->nullable();
            $table->timestamp('actual_completion')->nullable();
            $table->uuid('assigned_employee_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('assignment_id')->references('assignment_id')->on('flight_gate_assignments')->onDelete('cascade');
            $table->foreign('assigned_employee_id')->references('employee_id')->on('employees')->onDelete('set null');
            $table->index('status');
            $table->index('task_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turnaround_tasks');
    }
};
