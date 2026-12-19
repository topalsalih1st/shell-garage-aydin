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
    Schema::create('orders', function (Blueprint $table) {
        $table->id('order_id');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete();
        $table->string('code')->unique(); // Sipariş takip kodu
        $table->decimal('total_amount', 10, 2)->default(0);
        $table->string('payment_method')->default('Kapıda Ödeme');
        $table->string('status')->default('Hazırlanıyor');
        $table->softDeletes();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
