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
    Schema::table('garage_vehicles', function (Blueprint $table) {
        $table->unsignedBigInteger('engine_id')->nullable()->after('model');
    });
    }

    public function down(): void
    {
    Schema::table('garage_vehicles', function (Blueprint $table) {
        $table->dropColumn('engine_id');
    });
    }
};
