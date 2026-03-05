<?php

namespace Tests\Feature\Api;

use App\Models\Nomenclature;
use App\Models\ProductionOrder;
use App\Models\TechnologyRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionOrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $role = \App\Models\Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $this->user = User::factory()->create(['email' => 'admin@test.com', 'role_id' => $role->id, 'is_active' => true]);
    }

    public function test_can_list_production_orders(): void
    {
        $token = $this->user->createToken('test')->plainTextToken;
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/production-orders');
        $response->assertStatus(200);
        $this->assertArrayHasKey('data', $response->json());
    }

    public function test_can_create_production_order(): void
    {
        $nomenclature = Nomenclature::factory()->create();
        $route = TechnologyRoute::factory()->create(['nomenclature_id' => $nomenclature->id]);
        $token = $this->user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/production-orders', [
                'number' => 'PO-001',
                'nomenclature_id' => $nomenclature->id,
                'quantity' => 100,
                'technology_route_id' => $route->id,
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('production_orders', ['number' => 'PO-001']);
    }
}
