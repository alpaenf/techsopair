<?php

namespace Tests\Feature;

use App\Models\RepairGuide;
use Database\Seeders\TechSoePairSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TechSoePairSeeder::class);
    }

    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_about_page_can_be_rendered(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_guides_index_can_be_rendered(): void
    {
        $response = $this->get('/guides');
        $response->assertStatus(200);
    }

    public function test_guide_detail_can_be_rendered(): void
    {
        $guide = RepairGuide::first();
        $this->assertNotNull($guide);

        $response = $this->get('/guides/' . $guide->slug);
        $response->assertStatus(200);
    }

    public function test_non_existent_guide_returns_404(): void
    {
        $response = $this->get('/guides/artikel-tidak-ada');
        $response->assertStatus(404);
    }
}
