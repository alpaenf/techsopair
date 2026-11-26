<?php

namespace Tests\Feature;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use App\Models\RepairGuide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->regularUser = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_device_catalog_and_create_device(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/devices');
        $response->assertStatus(200);

        $storeResponse = $this->actingAs($this->admin)->post('/admin/devices', [
            'brand' => 'Google',
            'model' => 'Pixel 8 Pro',
            'estimated_market_value' => 8500000,
            'release_year' => 2023,
            'is_active' => true,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('devices', [
            'brand' => 'Google',
            'model' => 'Pixel 8 Pro',
        ]);
    }

    public function test_admin_can_manage_damage_categories_and_symptoms(): void
    {
        $existingCat = DamageCategory::create([
            'name' => 'Layar & Display',
            'slug' => 'layar-display',
        ]);
        $existingCat->repairComponents()->create([
            'name' => 'Kaca Depan',
            'slug' => 'kaca-depan',
        ]);
        $existingCat->symptoms()->create([
            'name' => 'Kaca retak',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/damages');
        $response->assertStatus(200);

        $catResponse = $this->actingAs($this->admin)->post('/admin/damages/categories', [
            'name' => 'Konektivitas & Sinyal',
            'description' => 'Masalah antena WiFi dan sinyal seluler',
        ]);
        $catResponse->assertRedirect();
        $category = DamageCategory::where('slug', 'konektivitas-sinyal')->first();
        $this->assertNotNull($category);

        $symResponse = $this->actingAs($this->admin)->post('/admin/damages/symptoms', [
            'damage_category_id' => $category->id,
            'name' => 'WiFi sering putus mendadak',
        ]);
        $symResponse->assertRedirect();
        $this->assertDatabaseHas('symptoms', [
            'name' => 'WiFi sering putus mendadak',
        ]);
    }

    public function test_admin_can_access_diagnoses_monitoring(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/diagnoses');
        $response->assertStatus(200);
    }

    public function test_admin_can_manage_repair_decision_rules(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/repair-decisions');
        $response->assertStatus(200);

        $updateResponse = $this->actingAs($this->admin)->post('/admin/repair-decisions', [
            'rules' => [
                [
                    'rule_key' => 'repair_threshold_ratio_strong',
                    'rule_value' => '38',
                ],
            ],
        ]);
        $updateResponse->assertRedirect();
    }

    public function test_admin_can_view_and_export_sdgs_impact(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/impact');
        $response->assertStatus(200);

        $exportResponse = $this->actingAs($this->admin)->get('/admin/impact/export');
        $exportResponse->assertStatus(200);
        $this->assertTrue(str_contains($exportResponse->headers->get('content-type'), 'text/csv'));
    }

    public function test_admin_can_manage_users_and_cannot_demote_self(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);

        // Promote regular user to admin
        $promoteResponse = $this->actingAs($this->admin)->put("/admin/users/{$this->regularUser->id}/role", [
            'role' => 'admin',
        ]);
        $promoteResponse->assertRedirect();
        $this->assertEquals('admin', $this->regularUser->fresh()->role);

        // Attempt to demote self should fail
        $demoteSelf = $this->actingAs($this->admin)->put("/admin/users/{$this->admin->id}/role", [
            'role' => 'user',
        ]);
        $demoteSelf->assertSessionHas('error');
        $this->assertEquals('admin', $this->admin->fresh()->role);
    }

    public function test_admin_can_view_system_settings_and_activity_logs(): void
    {
        $settings = $this->actingAs($this->admin)->get('/admin/settings');
        $settings->assertStatus(200);

        $logs = $this->actingAs($this->admin)->get('/admin/activity-logs');
        $logs->assertStatus(200);
    }

    public function test_regular_user_cannot_access_any_admin_routes(): void
    {
        $routes = [
            '/admin/dashboard',
            '/admin/devices',
            '/admin/damages',
            '/admin/spare-parts',
            '/admin/diagnoses',
            '/admin/repair-costs',
            '/admin/repair-decisions',
            '/admin/guides',
            '/admin/impact',
            '/admin/users',
            '/admin/settings',
            '/admin/activity-logs',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($this->regularUser)->get($route);
            $response->assertStatus(403);
        }
    }
}
