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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->unsignedBigInteger('estimated_market_value')->default(0);
            $table->integer('release_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['brand', 'model']);
        });

        Schema::create('damage_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category');
            $table->timestamps();
        });

        Schema::create('component_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('component_id')->constrained()->cascadeOnDelete();
            $table->string('quality_tier'); // e.g. Original / OEM, High Grade
            $table->unsignedBigInteger('price_min');
            $table->unsignedBigInteger('price_max');
            $table->unsignedBigInteger('labor_cost_min')->default(50000);
            $table->unsignedBigInteger('labor_cost_max')->default(150000);
            $table->string('price_type')->default('referensi'); // referensi, simulasi, input_mitra
            $table->string('source')->default('TechSoePair Benchmark Reference');
            $table->timestamp('updated_at_source')->nullable();
            $table->timestamps();
        });

        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->foreignId('damage_category_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->string('analysis_mode')->default('simulation'); // simulation, ai_vision, rule_engine
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('diagnosis_symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->foreignId('symptom_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('diagnosis_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->unsignedBigInteger('file_size');
            $table->string('mime_type');
            $table->timestamps();
        });

        Schema::create('diagnosis_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->string('detected_category');
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->json('possible_causes')->nullable();
            $table->json('action_recommendations')->nullable();
            $table->json('bounding_box')->nullable();
            $table->string('model_version')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('repair_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->string('component_name');
            $table->unsignedBigInteger('parts_cost_min');
            $table->unsignedBigInteger('parts_cost_max');
            $table->unsignedBigInteger('labor_cost_min');
            $table->unsignedBigInteger('labor_cost_max');
            $table->unsignedBigInteger('total_cost_min');
            $table->unsignedBigInteger('total_cost_max');
            $table->string('price_type')->default('referensi');
            $table->string('price_source')->default('TechSoePair Benchmark Reference');
            $table->string('recommendation_type'); // repair, replace, insufficient_data
            $table->text('recommendation_reason');
            $table->unsignedBigInteger('device_value_estimate')->nullable();
            $table->timestamps();
        });

        Schema::create('repair_guides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('summary');
            $table->longText('content');
            $table->integer('reading_time')->default(5);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_guides');
        Schema::dropIfExists('repair_costs');
        Schema::dropIfExists('diagnosis_results');
        Schema::dropIfExists('diagnosis_images');
        Schema::dropIfExists('diagnosis_symptoms');
        Schema::dropIfExists('diagnoses');
        Schema::dropIfExists('component_prices');
        Schema::dropIfExists('components');
        Schema::dropIfExists('symptoms');
        Schema::dropIfExists('damage_categories');
        Schema::dropIfExists('devices');
    }
};
