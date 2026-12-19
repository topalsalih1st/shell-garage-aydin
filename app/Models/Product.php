<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey ="product_id";
    public $incrementing = true;

    protected $fillable = [
        "product_id",
        "category_id",
        "name",
        "price",
        "old_price",
        "lead",
        "description",
        "slug",
        "stock",
        "is_active"
    ];

    public function category() {
        return $this->hasOne(Category::class,"category_id","category_id");
    }
    public function images() {
        return $this->hasMany(ProductImage::class,"product_id","product_id");
    }
    public function vehicleModels()
    {
    return $this->belongsToMany(
         Brand::class,
        'product_vehicle_model',
        'product_id',       // Pivot tablodaki bu modele ait foreign key
        'vehicle_model_id', // Pivot tablodaki VehicleModel'e ait foreign key
        'product_id',       // Product tablosunun asıl anahtarı
        'id'                // vehicle_models tablosunun asıl anahtarı
    );
    }
}
