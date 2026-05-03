<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_listed_with_search_and_pagination(): void
    {
        Product::factory()->create(['name' => 'Premium Office Chair', 'price' => 250, 'stock' => 8]);
        Product::factory(3)->create();

        $response = $this->getJson('/api/v1/products?search=chair&per_page=5');

        $response->assertOk()
            ->assertJsonPath('data.0.name', 'Premium Office Chair')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'price', 'stock', 'in_stock', 'created_at', 'updated_at', 'deleted_at'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_guest_cannot_create_products(): void
    {
        $this->postJson('/api/v1/products', [
            'name' => 'Desk Lamp',
            'description' => 'Adjustable lamp for workspaces.',
            'price' => 35,
            'stock' => 12,
        ])->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_update_and_soft_delete_product(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $created = $this->postJson('/api/v1/products', [
            'name' => 'Warehouse Shelf',
            'description' => 'Steel storage shelf.',
            'price' => 120.5,
            'stock' => 20,
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Warehouse Shelf')
            ->json('data');

        $this->putJson("/api/v1/products/{$created['id']}", [
            'name' => 'Warehouse Shelf Pro',
            'price' => 150,
            'stock' => 18,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Warehouse Shelf Pro');

        $this->deleteJson("/api/v1/products/{$created['id']}")
            ->assertOk()
            ->assertJsonPath('message', 'Product deleted successfully.');

        $this->assertSoftDeleted('products', ['id' => $created['id']]);
    }

    public function test_product_validation_errors_are_json(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/products', [
            'name' => '',
            'price' => -1,
            'stock' => -4,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'stock']);
    }
}
