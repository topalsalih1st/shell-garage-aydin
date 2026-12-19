<?php

namespace Tests\Feature\Http\Controllers\Backend;

use App\Models\Category;
use Tests\TestCase;
use Illuminate\Support\Str;

class ProductControllerTest extends TestCase
{
    public function test_resource_index_page_status(){
        $response = $this->get('/products');
        $response->assertOk();
    }

    public function test_resource_index_url_goes_to_correct_view(){
        $response =$this->get('/products');
        $response->assertViewIs('backend.products.index');
    }
    public function test_resource_create_form_page_status(){
        $response = $this->get('/products/create');
        $response->assertOk();

    }
    public function test_resource_create_form_goes_to_correct_view(){
        $response = $this->get('/products/create');
        $response->assertViewIs('backend.products.insert_form');


    }
    public function test_products_new_resource_is_created(){
        
        $suffix = Str::random();
        $data = [
            "category_id" => 444,
            "name" => "Deneme Ürünü-".$suffix,
            "price" => 67.12,
            "old_price" =>97.12,
            "lead" => "Bu alan kısa açıklama alanıdır"
        ];

        $response = $this->post('/products', $data);
        $response->assertRedirect('/products');
    }
     public function test_products_new_resource_is_created_with_optional_fields(){
        
        $suffix = Str::random();
        $data = [
            "category_id" => 444,
            "name" => "İndirimli Ürün-".$suffix,
            "price" => 67.12,
            "old_price" => 97.12,
            "lead" => "Bu alan kısa açıklama alanıdır"
        ];

        $response = $this->post('/products', $data);
        $response->assertRedirect('/products');
    }
    public function test_products_existing_user_is_updated()
    {
        $entity = Product::all()->last();
        $entity->name ="UPDATED" . $entity->name;
        $entity->slug ="UPDATED" . $entity->slug;
        $data = $entity->toArray();
        $response = $this->put('/products/'. $entity->product_id, $data);
        $response->assertRedirect('/products');
    }
    public function test_products_latest_user_is_deleted()
    {
        $entity = Product::all()->last();
        $id =$entity->product_id;
        $response = $this->delete('/products/' . $id);
        $response->assertOk();
        $response->assertJson(["messsage" => "Done", "id" => $id]);
        $this->assertDeleted($entity);
    }



}

