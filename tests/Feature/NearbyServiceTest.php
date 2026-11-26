<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NearbyServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_nearby_services(): void
    {
        $response = $this->getJson('/api/nearby-services');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_search_nearby_services_with_coordinates(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/nearby-services?lat=-6.2088&lng=106.8456&radius=5000&brand=Apple');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'is_simulated',
            'source',
            'keyword_used',
            'search_center' => ['lat', 'lng'],
            'radius_meters',
            'total_results',
            'places' => [
                '*' => [
                    'id',
                    'name',
                    'address',
                    'rating',
                    'user_ratings_total',
                    'phone_number',
                    'latitude',
                    'longitude',
                    'distance_km',
                    'google_maps_url',
                    'directions_url',
                    'is_verified_authorized',
                    'brand_specialization',
                    'open_now',
                ]
            ],
        ]);
        $response->assertJson([
            'status' => 'success',
            'keyword_used' => 'Service iPhone',
        ]);
    }

    public function test_authenticated_user_can_search_with_manual_location_query(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/nearby-services?query=Bandung&brand=Xiaomi');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'keyword_used' => 'Service Xiaomi',
        ]);
        $this->assertEquals(-6.9175, $response->json('search_center.lat'));
        $this->assertNotEmpty($response->json('places'));
    }

    public function test_authenticated_user_can_search_nearby_services_in_purbalingga(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/nearby-services?query=Purbalingga&brand=Apple');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'keyword_used' => 'Service iPhone',
        ]);
        $this->assertEquals(-7.3886, $response->json('search_center.lat'));
        $this->assertEquals(109.3639, $response->json('search_center.lng'));
        
        $firstPlace = $response->json('places.0');
        $this->assertStringContainsString('Purbalingga', $firstPlace['name']);
        $this->assertLessThanOrEqual(1.0, $firstPlace['distance_km']);
    }

    public function test_search_nearby_services_validates_coordinate_bounds(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/nearby-services?lat=999&lng=999');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['lat', 'lng']);
    }
}
