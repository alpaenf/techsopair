<?php

namespace Tests\Feature;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use App\Models\User;
use Database\Seeders\TechSoePairSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SdgsImpactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TechSoePairSeeder::class);
    }

    public function test_public_user_can_access_sdgs_impact_dashboard(): void
    {
        $response = $this->get('/impact');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Impact/Index')
            ->has('metrics')
            ->has('filters')
        );
    }

    public function test_authenticated_user_can_submit_repair_confirmation(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $user->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
            'analysis_mode' => 'simulation',
            'is_simulation' => false,
        ]);

        RepairCost::create([
            'diagnosis_id' => $diagnosis->id,
            'component_name' => 'Layar LCD Assembly',
            'parts_cost_min' => 450000,
            'parts_cost_max' => 850000,
            'labor_cost_min' => 75000,
            'labor_cost_max' => 125000,
            'total_cost_min' => 525000,
            'total_cost_max' => 975000,
            'price_type' => 'referensi',
            'price_source' => 'TechSoePair Benchmark Reference',
            'recommendation_type' => 'repair',
            'recommendation_reason' => 'Perbaikan sangat hemat.',
            'device_value_estimate' => 2500000,
        ]);

        $payload = [
            'is_repaired' => true,
            'replaced_components' => ['Layar / LCD OEM', 'Kaca Tempered'],
            'actual_cost' => 600000,
            'is_still_in_use' => true,
            'replacement_cancelled' => true,
            'device_disposition' => 'active_daily',
            'technician_type' => 'independent_repair_shop',
            'rating' => 5,
            'feedback_notes' => 'Layar kembali jernih di bengkel Purbalingga.',
        ];

        $response = $this->actingAs($user)->post("/diagnosis/{$diagnosis->id}/confirm-repair", $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('repair_confirmations', [
            'diagnosis_id' => $diagnosis->id,
            'user_id' => $user->id,
            'is_repaired' => true,
            'actual_cost' => 600000,
            'is_still_in_use' => true,
            'replacement_cancelled' => true,
            'is_demo' => false,
        ]);
    }

    public function test_user_cannot_confirm_repair_for_another_users_diagnosis(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $owner->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($stranger)->post("/diagnosis/{$diagnosis->id}/confirm-repair", [
            'is_repaired' => true,
            'actual_cost' => 300000,
            'is_still_in_use' => true,
            'replacement_cancelled' => true,
            'device_disposition' => 'active_daily',
        ]);

        $response->assertStatus(403);
    }
}
