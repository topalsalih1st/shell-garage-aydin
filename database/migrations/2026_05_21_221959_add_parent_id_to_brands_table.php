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
    Schema::table('brands', function (Blueprint $table) {
        // Kendine bağlanabilmesi için parent_id sütunu ekliyoruz
        $table->unsignedBigInteger('parent_id')->nullable()->after('id');
        
        // Veritabanı güvenliği için yabancı anahtar ilişkisi
        $table->foreign('parent_id')->references('id')->on('brands')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('brands', function (Blueprint $table) {
        $table->dropForeign(['parent_id']);
        $table->dropColumn('parent_id');
    });
}
};
