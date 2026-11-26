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
        Schema::create('repair_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained('diagnoses')->cascadeOnDelete()->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_repaired')->default(true);
            $table->json('replaced_components')->nullable();
            $table->unsignedBigInteger('actual_cost')->default(0);
            $table->boolean('is_still_in_use')->default(true);
            $table->boolean('replacement_cancelled')->default(false);
            $table->string('device_disposition')->default('active_daily'); // active_daily, secondary_backup, recycled_ewaste, stored_unused, resold
            $table->string('technician_type')->default('independent_repair_shop'); // independent_repair_shop, brand_service_center, diy_self_repair, other
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('feedback_notes')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_repaired']);
            $table->index(['is_demo', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_confirmations');
    }
};
