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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->uuid('appointment_token')->unique(); // Randevu takip kodu
       
        
        // İlişkiler
        // Önceki member_id ile ilgili her şeyi sil, sadece bunu ekle:
        // 1. Sütunu oluştur (Users tablosundaki 'user_id' ile aynı tipte olması için)
        $table->unsignedBigInteger('member_id')->nullable();

        // 2. İlişkiyi KUR (Buraya dikkat: 'id' yerine 'user_id' yazıyoruz!)
        $table->foreign('member_id')
        ->references('user_id') // Senin users tablandaki anahtarın adı bu!
        ->on('users')
        ->onDelete('set null');
        $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
        
        
        // Müşteri ve Araç Bilgileri
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->string('vehicle_make');  // Tofaş
        $table->string('vehicle_model'); // Doğan SLX
        $table->string('plate_number');  // 09 SG 1996
        
        // Zaman Bilgileri (Hata aldığın yer burasıydı, düzelttik)
        $table->date('appointment_date'); // Randevu Günü
        $table->time('start_time');       // Başlangıç Saati
        $table->time('end_time');         // Bitiş Saati
        
        $table->string('status')->default('pending'); // pending, confirmed, cancelled
        $table->text('notes')->nullable(); // Müşteri notu
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
