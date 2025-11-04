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
        Schema::create('lost_items', function (Blueprint $table) {
            $table->uuid('lost_item_id')->primary();
            $table->uuid('logged_by_employee_id');
            $table->string('item_type', 100);
            $table->string('flight_number', 10)->nullable();
            $table->string('location', 255);
            $table->timestamp('time_found');
            $table->string('photo_path', 255)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['Reported', 'Claimed', 'Disposed'])->default('Reported');
            $table->uuid('claiming_passenger_manifest_id')->nullable();
            $table->timestamps();
            
            $table->foreign('logged_by_employee_id')->references('employee_id')->on('employees')->onDelete('restrict');
            $table->foreign('claiming_passenger_manifest_id')->references('passenger_manifest_id')->on('passenger_manifests')->onDelete('set null');
            $table->index('status');
            $table->index('time_found');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lost_items');
    }
};
