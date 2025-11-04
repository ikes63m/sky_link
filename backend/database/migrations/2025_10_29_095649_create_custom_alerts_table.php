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
        Schema::create('custom_alerts', function (Blueprint $table) {
            $table->uuid('alert_id')->primary();
            $table->uuid('created_by_employee_id');
            $table->enum('alert_type', ['Flight_Landing', 'Gate_Change', 'Security', 'Custom'])->default('Custom');
            $table->string('origin_country', 3)->nullable();
            $table->string('flight_number', 10)->nullable();
            $table->integer('minutes_before')->nullable(); // Minutes before event to trigger
            $table->text('message');
            $table->boolean('is_active')->default(true);
            $table->timestamp('triggered_at')->nullable();
            $table->timestamps();
            
            $table->foreign('created_by_employee_id')->references('employee_id')->on('employees')->onDelete('cascade');
            $table->index('is_active');
            $table->index('alert_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_alerts');
    }
};
