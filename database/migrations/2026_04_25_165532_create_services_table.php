<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Örn: Periyodik Bakım
        $table->decimal('price', 10, 2)->nullable(); // İstersen fiyat ekleyebilirsin
        $table->integer('duration')->default(60); // Tahmini kaç dakika sürer?
        $table->boolean('status')->default(true); // Hizmet aktif mi?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
