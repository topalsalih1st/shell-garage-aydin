<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('garage_vehicles', function (Blueprint $table) {
        $table->id('vehicle_id');
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        $table->string('plate')->nullable();
        $table->string('brand');
        $table->string('model');
        $table->string('year')->nullable();
        $table->string('engine')->nullable();
        $table->string('vin')->nullable();
        $table->boolean('is_active')->default(false);
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('garage_vehicles');
    }
};