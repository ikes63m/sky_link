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
        Schema::create('activities', function (Blueprint $table) {
            $table->uuid('activity_id')->primary();
            $table->string('action', 100);
            $table->string('entity_type', 100)->nullable();
            $table->uuid('entity_id')->nullable();
            $table->uuid('actor_id')->nullable();
            $table->string('actor_type', 100)->nullable();
            $table->text('details')->nullable();
            $table->timestamps();

            $table->index(['entity_type', 'entity_id'], 'idx_activity_entity');
            $table->index(['actor_type', 'actor_id'], 'idx_activity_actor');
            $table->index('action', 'idx_activity_action');
            $table->index('created_at', 'idx_activity_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};


