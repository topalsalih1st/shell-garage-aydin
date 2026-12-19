<?php

namespace Tests\Feature\Http\Backend;
use App\Models\ProductImage;
use Tests\TestCase;

class ProductImageControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_index_page()
    {
        $response = $this->get('/products/1/images');
        $response->assertStatus(200);
    }
    public function test_index_url_goes_to_correct_view()
    {
        $response = $this->get('/products/1/images');
        $response->assertViewIs("backend.images.index");
    }
    public function test_address_create_form_page_status(){
        $response = $this->get('/products/1/images/create');
        $response->assertOk();

    }
    public function test_products_create_form_goes_to_correct_view(){
        $response = $this->get('/products/1/images/create');
        $response->assertViewIs('backend.images.insert_form');


    }
    public function test_new_resource_is_created(){
        $data = [
            "product_id" => 1,
            "image_url" => "Çanakkale", 
        ];

        $response = $this->post('/products/1/images', $data);
        $response->assertRedirect('/products/1/images');
    }
    public function test_existing_resource_is_updated()
    {
        $entity = ProductImage::all()->last();
        $entity->city ="EDITED: " . $entity->alt;
        $id =$entity->image_id;
        $data = $entity->toArray();
        $response = $this->put('/products/1/images/'. $id, $data);
        $response->assertRedirect('/products/1/images');
    }
    public function test_latest_resource_is_deleted()
    {
        $entity = User::all()->last();
        $id =$entity->image_id;
        $response = $this->delete('/products/1/images/' . $id);
        $response->assertJson(["messsage" => "Done", "id" => $id]);

    }
}
