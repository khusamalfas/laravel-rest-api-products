<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);
    }
    public function test_user_can_create_product(): void
    {
        $this->authenticate();

        $payload = [
            'sku'   => 'TEST-001',
            'name'  => 'Test Product',
            'price' => 99.99,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertCreated()->assertJsonPath('sku', 'TEST-001');

        $this->assertDatabaseHas('products', [
            'sku'  => 'TEST-001',
            'name' => 'Test Product',
        ]);
    }

    public function test_guest_cannot_access_products(): void
    {
        $response = $this->getJson('/api/products');
        $response->assertUnauthorized();
    }
}
