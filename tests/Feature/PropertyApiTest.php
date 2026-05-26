<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Agency;
use App\Models\Agent;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create agency and agent
        $agency = Agency::create([
            'name' => 'Agency Test',
            'email' => 'test@agency.com'
        ]);

        $user = User::create([
            'name' => 'Agent User',
            'email' => 'agent.test@immo.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
        ]);

        $agent = Agent::create([
            'user_id' => $user->id,
            'agency_id' => $agency->id,
            'phone' => '123456789'
        ]);

        // Create a property in Nice (lat 43.7, lng 7.26)
        Property::create([
            'agent_id' => $agent->id,
            'title' => 'Property Nice',
            'description' => 'A nice villa in Nice.',
            'type' => 'maison',
            'type_transaction' => 'vente',
            'price' => 500000,
            'surface' => 120,
            'latitude' => 43.7034,
            'longitude' => 7.2663,
            'address' => 'Nice, France',
            'status' => 'active',
        ]);

        // Create a property in Paris (lat 48.8, lng 2.35)
        Property::create([
            'agent_id' => $agent->id,
            'title' => 'Property Paris',
            'description' => 'A nice apartment in Paris.',
            'type' => 'appartement',
            'type_transaction' => 'location',
            'price' => 1500,
            'surface' => 45,
            'latitude' => 48.8566,
            'longitude' => 2.3522,
            'address' => 'Paris, France',
            'status' => 'active',
        ]);
    }

    /**
     * Test getting properties without filters.
     */
    public function test_get_all_properties(): void
    {
        $response = $this->getJson('/api/properties');

        $response->assertStatus(200)
                 ->assertJsonCount(2);
    }

    /**
     * Test filtering properties by type and transaction.
     */
    public function test_filter_properties(): void
    {
        // Filter by location (rent)
        $response = $this->getJson('/api/properties?type_transaction=location');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Property Paris']);

        // Filter by price range
        $response = $this->getJson('/api/properties?min_price=400000');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Property Nice']);
    }

    /**
     * Test proximity filtering (GPS filter).
     */
    public function test_gps_proximity_filter(): void
    {
        // Query near Nice center (lat 43.7, lng 7.26) with a 20km radius
        $response = $this->getJson('/api/properties?latitude=43.7000&longitude=7.2600&radius=20');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Property Nice']);

        // Query near Paris (lat 48.8, lng 2.35)
        $response = $this->getJson('/api/properties?latitude=48.8500&longitude=2.3500&radius=10');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Property Paris']);
    }

    /**
     * Test user authentication register and login.
     */
    public function test_user_auth_flow(): void
    {
        // 1. Register Client
        $registerData = [
            'name' => 'John Client',
            'email' => 'john.client@example.com',
            'password' => 'password123',
            'role' => 'client'
        ];
        $response = $this->postJson('/api/register', $registerData);
        $response->assertStatus(201)
                 ->assertJsonStructure(['access_token', 'token_type', 'user']);

        // 2. Login
        $loginData = [
            'email' => 'john.client@example.com',
            'password' => 'password123'
        ];
        $response = $this->postJson('/api/login', $loginData);
        $response->assertStatus(200)
                 ->assertJsonStructure(['access_token', 'user']);
    }
}
