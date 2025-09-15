<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;

class ProductIndexTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_authenticated_user_can_list_products()
    {
        $user = User::factory()->create();
        Product::factory()->count(3)->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'description', 'price', 'stock_quantity', 'created_at', 'updated_at']
                ],
                'message', 'errors'
            ])
            ->assertJson([
                'message' => 'Lista de produtos obtida com sucesso',
                'errors' => null,
            ]);

        $this->assertCount(3, $response->json('data'));
    }
}
