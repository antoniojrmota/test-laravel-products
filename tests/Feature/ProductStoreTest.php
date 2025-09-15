<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;

class ProductStoreTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_authenticated_user_can_create_product()
    {
    $user = User::factory()->create();
    $this->assertInstanceOf(User::class, $user);
        $payload = [
            'name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_quantity' => $this->faker->numberBetween(1, 100),
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id', 'name', 'description', 'price', 'stock_quantity', 'created_at', 'updated_at'
                ],
                'message', 'errors'
            ])
            ->assertJson([
                'message' => 'Produto criado com sucesso',
                'errors' => null,
            ]);

        $this->assertDatabaseHas('products', [
            'name' => $payload['name'],
            'description' => $payload['description'],
            'price' => $payload['price'],
            'stock_quantity' => $payload['stock_quantity'],
        ]);
    }
}
