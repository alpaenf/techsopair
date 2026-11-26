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
        // 1. Add role and is_active to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password')->index();
            $table->boolean('is_active')->default(true)->after('role');
        });

        // 2. Catalog sources for smartphone catalog management
        Schema::create('catalog_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('format')->default('csv'); // csv, json, api
            $table->string('source_url')->nullable();
            $table->string('connection_status')->default('idle'); // connected, idle, failed
            $table->timestamp('last_synced_at')->nullable();
            $table->json('sync_summary')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Dynamic Repair Decision Rules (Repair vs Replace criteria)
        Schema::create('repair_decision_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_key')->unique();
            $table->string('rule_name');
            $table->text('rule_value');
            $table->string('value_type')->default('string'); // integer, float, string, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 4. Activity Logs for auditing admin and critical system actions
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // e.g. 'import_catalog', 'update_role', 'update_price'
            $table->string('module')->index(); // 'catalog', 'user', 'spare_part', 'system', 'damage'
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        // 5. Connect repair_guides to damage_categories
        Schema::table('repair_guides', function (Blueprint $table) {
            $table->foreignId('damage_category_id')->nullable()->after('category')->constrained('damage_categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repair_guides', function (Blueprint $table) {
            $table->dropForeign(['damage_category_id']);
            $table->dropColumn('damage_category_id');
        });

        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('repair_decision_rules');
        Schema::dropIfExists('catalog_sources');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
