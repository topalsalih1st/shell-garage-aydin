<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleModel extends Model
{
    protected $table = 'vehicle_models';

    protected $fillable = [
        'brand_id',
        'parent_id',
        'name',
        'slug'
    ];

    // Bağlı olduğu ana marka (Citroen)
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    // Bir modelin altındaki varyantlar / motorlar (C-Elysée altındaki 1.6 HDI, 1.2 PureTech)
    public function childrens()
    {
        return $this->hasMany(VehicleModel::class, 'parent_id', 'id');
    }

    // Bir motorun bağlı olduğu üst model (1.6 HDI -> C-Elysée)
    public function parent()
    {
        return $this->belongsTo(VehicleModel::class, 'parent_id', 'id');
    }

    // Bu araca/motora uyumlu ürünler (Yağlar ve filtreler)
    public function products()
    {
    return $this->belongsToMany(
        Product::class,
        'product_vehicle_model',
        'vehicle_model_id', // Pivot tablodaki bu modele ait foreign key
        'product_id',       // Pivot tablodaki Product'a ait foreign key
        'id',               // vehicle_models tablosunun asıl anahtarı
        'product_id'        // Product tablosunun asıl anahtarı
    );
    }
}