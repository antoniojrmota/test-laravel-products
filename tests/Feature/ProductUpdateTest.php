<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;

class ProductUpdateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_authenticated_user_can_update_product()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Produto Original',
            'description' => 'Descrição original',
            'price' => 100.00,
            'stock_quantity' => 10,
        ]);

        $payload = [
            'name' => 'Produto Atualizado',
            'description' => 'Descrição atualizada',
            'price' => 150.00,
            'stock_quantity' => 20,
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->putJson("/api/products/{$product->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id', 'name', 'description', 'price', 'stock_quantity', 'created_at', 'updated_at'
                ],
                'message', 'errors'
            ])
            ->assertJson([
                'message' => 'Produto atualizado com sucesso',
                'errors' => null,
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produto Atualizado',
            'description' => 'Descrição atualizada',
            'price' => 150.00,
            'stock_quantity' => 20,
        ]);
    }
}
