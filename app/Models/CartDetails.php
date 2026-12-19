<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartDetails extends Model
{
    use HasFactory;

    protected $primaryKey = "card_detail_id";

    protected $fillable = [
        "card_detail_id",
        "card_id",
        "product_id",
        "quantity"
    ];

    public function product()
    {
        return $this->hasOne(Product::class, "product_id", "product_id");
    }

}
