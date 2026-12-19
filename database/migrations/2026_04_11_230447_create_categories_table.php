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
    Schema::create('categories', function (Blueprint $table) {
        $table->bigIncrements('category_id'); // Ana anahtar
        $table->unsignedBigInteger('parent_id')->nullable(); // Buraya ekledik
        $table->string('name');
        $table->string('slug')->unique();
        $table->tinyInteger('is_active')->default(1);
        $table->softDeletes();
        $table->timestamps();

        // Foreign key bağlantısını da buraya monte ediyoruz
        $table->foreign('parent_id')
              ->references('category_id')
              ->on('categories')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
