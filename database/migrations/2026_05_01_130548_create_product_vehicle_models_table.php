<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Önce varsa eski tabloyu silelim
    Schema::dropIfExists('product_vehicle_model');

    Schema::create('product_vehicle_model', function (Blueprint $table) {
        $table->id();
        
        $table->unsignedBigInteger('product_id');
        $table->unsignedBigInteger('vehicle_model_id');

        // BURASI ÇOK KRİTİK: 'id' yerine 'product_id' yazdık
        $table->foreign('product_id')
              ->references('product_id') 
              ->on('products')
              ->onDelete('cascade');

        // vehicle_models tablandaki anahtar büyük ihtimalle 'id'dir, onu kontrol et
        $table->foreign('vehicle_model_id')
              ->references('id') 
              ->on('vehicle_models')
              ->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('product_vehicle_models');
    }
};
