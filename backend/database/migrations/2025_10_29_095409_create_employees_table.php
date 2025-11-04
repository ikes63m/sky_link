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
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('employee_id')->primary();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->enum('department', ['Security', 'ATC', 'Ramp', 'Catering', 'Baggage', 'Gate_Assignment', 'Customs', 'Maintenance', 'IT', 'Lost_Found', 'Retail']);
            $table->string('job_title', 50);
            $table->string('contact_phone', 15)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('department');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
