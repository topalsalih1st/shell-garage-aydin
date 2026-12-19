<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    // Kendi tablonuzdaki sütunlara göre
    protected $fillable = [
        'name',
        'slug',
        'parent_id'
    ];

    // Mega menünün çalıştığı alt kırılımlar (Marka -> Model -> Motor)
    public function childrens()
    {
        return $this->hasMany(Brand::class, 'parent_id', 'id');
    }

    // Üst bağlantı
    public function parent()
    {
        return $this->belongsTo(Brand::class, 'parent_id', 'id');
    }

    // Eğer araç model tablosu ile bağımsız bir ilişki gerekecekse
    public function vehicleModels()
    {
        return $this->hasMany(VehicleModel::class, 'brand_id');
    }
    // Motor tipine / modele atanmış ürünler (Yağlar ve Filtreler)
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_vehicle_model',
            'vehicle_model_id', // pivot tablodaki araç/motor ID'si
            'product_id',       // pivot tablodaki ürün ID'si
            'id',               // Brand tablosundaki id
            'product_id'        // Product tablosundaki primaryKey
        );
    }

}