<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class US02ProductTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => 1,
        ]);
    }

    public function test_admin_can_view_products_index(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertStatus(200);
    }

    public function test_product_creation_requires_valid_fields(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), []);

        $response->assertSessionHasErrors();
    }

    public function test_admin_can_create_product(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Filtreler',
            'slug' => 'filtreler',
            'is_active' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Shell Helix HX7 10W-40 4L',
            'slug' => 'shell-helix-hx7-10w-40-4l',
            'category_id' => $category->category_id ?? $category->id,
            'price' => 1250,
            'old_price' => 1500,
            'stock' => 20,
            'lead' => 'Kısa açıklama',
            'description' => 'Ürün açıklaması',
            'is_active' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'Shell Helix HX7 10W-40 4L',
        ]);
    }
}