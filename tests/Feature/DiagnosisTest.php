<?php

namespace Tests\Feature;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\Symptom;
use App\Models\User;
use Database\Seeders\TechSoePairSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DiagnosisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TechSoePairSeeder::class);
    }

    public function test_unauthenticated_user_cannot_access_diagnosis_form(): void
    {
        $response = $this->get('/diagnosis');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_diagnosis_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/diagnosis');
        $response->assertStatus(200);
    }

    public function test_diagnosis_validation_requires_device_category_and_symptoms(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/diagnosis', []);
        $response->assertSessionHasErrors(['device_id', 'damage_category_id', 'symptoms']);
    }

    public function test_authenticated_user_can_submit_diagnosis_and_receive_results(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();
        $symptoms = Symptom::where('damage_category_id', $category->id)->take(2)->pluck('id')->toArray();

        $fakePhoto = UploadedFile::fake()->image('retak_layar.jpg', 600, 800);

        $response = $this->actingAs($user)->post('/diagnosis', [
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'symptoms' => $symptoms,
            'description' => 'Smartphone terjatuh dari meja dan layar retak.',
            'images' => [$fakePhoto],
        ]);

        $this->assertDatabaseHas('diagnoses', [
            'user_id' => $user->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
        ]);

        $diagnosis = Diagnosis::where('user_id', $user->id)->first();
        $this->assertNotNull($diagnosis);
        $this->assertNotNull($diagnosis->result);
        $this->assertNotNull($diagnosis->repairCost);
        $this->assertCount(1, $diagnosis->images);

        $response->assertRedirect(route('diagnosis.show', $diagnosis->id));
    }

    public function test_user_can_view_own_diagnosis(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $user->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
            'is_simulation' => true,
        ]);

        $response = $this->actingAs($user)->get('/diagnosis/' . $diagnosis->id);
        $response->assertStatus(200);
    }

    public function test_user_cannot_view_another_users_diagnosis(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $user1->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
            'is_simulation' => true,
        ]);

        $response = $this->actingAs($user2)->get('/diagnosis/' . $diagnosis->id);
        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_view_diagnosis_history_and_dashboard(): void
    {
        $user = User::factory()->create();

        $responseHistory = $this->actingAs($user)->get('/diagnosis/history');
        $responseHistory->assertStatus(200);

        $responseDashboard = $this->actingAs($user)->get('/dashboard');
        $responseDashboard->assertStatus(200);
    }

    public function test_ai_diagnosis_detects_defect_classes_from_segmentation_dataset(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::where('slug', 'layar')->first();
        $symptom = Symptom::where('name', 'like', '%Goresan%')->first();

        $this->assertNotNull($symptom);

        $response = $this->actingAs($user)->post('/diagnosis', [
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'symptoms' => [$symptom->id],
            'description' => 'Ada goresan halus dan baret scratch di permukaan kaca.',
        ]);

        $diagnosis = Diagnosis::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($diagnosis->result);
        $this->assertStringContainsString('Scratch', $diagnosis->result->detected_category);
        $this->assertEquals('TechSoePair-YOLOv8-DefectSeg-v1.2', $diagnosis->result->model_version);
    }

    public function test_oil_contamination_defect_triggers_further_inspection_required(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::where('slug', 'layar')->first();
        $symptom = Symptom::where('name', 'like', '%minyak%')->first();

        $this->assertNotNull($symptom);

        $response = $this->actingAs($user)->post('/diagnosis', [
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'symptoms' => [$symptom->id],
            'description' => 'Ada tetesan minyak dan rembesan cairan oil pada bodi dan pinggir layar.',
        ]);

        $diagnosis = Diagnosis::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($diagnosis->result);
        $this->assertStringContainsString('Oil', $diagnosis->result->detected_category);
        $this->assertEquals('further_inspection', $diagnosis->repairCost->recommendation_type);
    }

    public function test_user_can_view_and_export_printable_pdf_report(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $user->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
            'is_simulation' => true,
        ]);

        $response = $this->actingAs($user)->get("/diagnosis/{$diagnosis->id}/pdf");
        $response->assertStatus(200);
        $response->assertSee('Lembar Diagnosis TechSoePair');
        $response->assertSee($device->brand);
    }

    public function test_other_user_cannot_export_another_users_pdf(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::first();

        $diagnosis = Diagnosis::create([
            'user_id' => $user1->id,
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'status' => 'completed',
            'is_simulation' => true,
        ]);

        $response = $this->actingAs($user2)->get("/diagnosis/{$diagnosis->id}/pdf");
        $response->assertStatus(403);
    }

    public function test_send_repair_reminders_command_executes_successfully(): void
    {
        $this->artisan('techsoepair:send-repair-reminders', ['--dry-run' => true])
            ->assertExitCode(0);
    }

    public function test_user_can_submit_diagnosis_with_unlisted_custom_device(): void
    {
        $user = User::factory()->create();
        $category = DamageCategory::where('slug', 'layar')->first();
        $symptom = Symptom::where('damage_category_id', $category->id)->first();

        $response = $this->actingAs($user)->post('/diagnosis', [
            'is_custom_device' => true,
            'custom_brand' => 'Infinix',
            'custom_model' => 'Zero 30 5G',
            'custom_market_value' => 3800000,
            'custom_release_year' => 2023,
            'damage_category_id' => $category->id,
            'symptoms' => [$symptom->id],
            'description' => 'Layar bergaris setelah terbentur.',
        ]);

        $this->assertDatabaseHas('devices', [
            'brand' => 'Infinix',
            'model' => 'Zero 30 5G',
            'is_custom' => true,
        ]);

        $diagnosis = Diagnosis::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($diagnosis);
        $this->assertEquals('Infinix', $diagnosis->device->brand);
        $this->assertTrue((bool) $diagnosis->device->is_custom);
        $this->assertNotNull($diagnosis->repairCost);
        $response->assertRedirect(route('diagnosis.show', $diagnosis->id));
    }

    public function test_healthy_normal_device_is_detected_as_optimal_condition_with_zero_repair_cost(): void
    {
        $user = User::factory()->create();
        $device = Device::first();
        $category = DamageCategory::where('slug', 'layar')->first();
        $symptom = Symptom::where('name', 'like', 'Pemeriksaan Rutin%')->where('damage_category_id', $category->id)->first();

        $this->assertNotNull($symptom);

        $response = $this->actingAs($user)->post('/diagnosis', [
            'device_id' => $device->id,
            'damage_category_id' => $category->id,
            'symptoms' => [$symptom->id],
            'description' => 'HP normal dan masih bagus, hanya ingin cek kesehatan gawai.',
        ]);

        $diagnosis = Diagnosis::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($diagnosis);
        $this->assertNotNull($diagnosis->result);
        $this->assertStringContainsString('Normal', $diagnosis->result->detected_category);
        $this->assertEquals(0.96, $diagnosis->result->confidence_score);

        $this->assertNotNull($diagnosis->repairCost);
        $this->assertEquals('optimal', $diagnosis->repairCost->recommendation_type);
        $this->assertEquals(0, $diagnosis->repairCost->total_cost_min);
        $this->assertEquals(0, $diagnosis->repairCost->total_cost_max);

        $response->assertRedirect(route('diagnosis.show', $diagnosis->id));
    }
}
