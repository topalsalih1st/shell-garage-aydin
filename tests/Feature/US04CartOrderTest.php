<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class US04CartOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_cart_page(): void
    {
        $response = $this->get(route('cart.view'));

        $response->assertStatus(200);
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $category = Category::create([
            'name' => 'Motor Yağı',
            'slug' => 'motor-yagi',
            'is_active' => 1,
        ]);

        $product = Product::create([
            'name' => 'Shell Helix Ultra 5W-40',
            'slug' => 'shell-helix-ultra-5w-40',
            'category_id' => $category->category_id ?? $category->id,
            'price' => 1850,
            'is_active' => 1,
        ]);

        $response = $this->post(route('cart.add', $product->product_id), [
            'quantity' => 1,
        ]);

        $response->assertRedirect();
    }

    public function test_guest_cannot_access_my_orders(): void
    {
        $response = $this->get(route('orders.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_orders_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('orders.index'));

        $response->assertStatus(200);
    }
}