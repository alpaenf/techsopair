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
        // 1. Price Sources (e.g. Tokopedia, Shopee, Authorized Service, Benchmark)
        Schema::create('price_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('platform')->default('Marketplace'); // Tokopedia, Shopee, Authorized, Offline
            $table->string('website_url')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
        });

        // 2. Repair Components (Catalog of repairable smartphone components)
        Schema::create('repair_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('difficulty_level')->default('Sedang'); // Mudah, Sedang, Tinggi
            $table->integer('estimated_repair_time_minutes')->default(60);
            $table->timestamps();
        });

        // 3. Device Compatible Components (Pivot with part numbers and compatibility)
        Schema::create('device_compatible_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->foreignId('repair_component_id')->constrained()->cascadeOnDelete();
            $table->string('part_number')->nullable();
            $table->text('compatibility_notes')->nullable();
            $table->timestamps();

            $table->unique(['device_id', 'repair_component_id'], 'dev_comp_unique');
        });

        // 4. Spare Part Prices (Multi-tier: Original, OEM, Aftermarket with Marketplace References)
        Schema::create('spare_part_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_compatible_component_id')->constrained('device_compatible_components')->cascadeOnDelete();
            $table->foreignId('price_source_id')->constrained()->cascadeOnDelete();
            $table->string('quality_tier'); // Original, OEM, Aftermarket
            $table->unsignedBigInteger('price_min');
            $table->unsignedBigInteger('price_max');
            $table->string('product_title')->nullable();
            $table->text('reference_url')->nullable();
            $table->date('last_checked_at')->nullable();
            $table->boolean('in_stock')->default(true);
            $table->timestamps();

            $table->index(['device_compatible_component_id', 'quality_tier'], 'part_quality_idx');
        });

        // 5. Repair Service Fees (Labor/installation fee benchmarks)
        Schema::create('repair_service_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_component_id')->constrained()->cascadeOnDelete();
            $table->string('device_brand')->nullable(); // null = all brands, or "Apple", "Samsung", etc.
            $table->string('service_tier')->default('Standar'); // Standar, Express, Service Center
            $table->unsignedBigInteger('labor_fee_min');
            $table->unsignedBigInteger('labor_fee_max');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 6. Extend diagnosis_results to store suspected components
        Schema::table('diagnosis_results', function (Blueprint $table) {
            $table->json('suspected_components')->nullable()->after('action_recommendations');
        });

        // 7. Extend repair_costs to store multi-tier cost breakdown
        Schema::table('repair_costs', function (Blueprint $table) {
            $table->json('tier_breakdown')->nullable()->after('price_source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repair_costs', function (Blueprint $table) {
            $table->dropColumn('tier_breakdown');
        });

        Schema::table('diagnosis_results', function (Blueprint $table) {
            $table->dropColumn('suspected_components');
        });

        Schema::dropIfExists('repair_service_fees');
        Schema::dropIfExists('spare_part_prices');
        Schema::dropIfExists('device_compatible_components');
        Schema::dropIfExists('repair_components');
        Schema::dropIfExists('price_sources');
    }
};
