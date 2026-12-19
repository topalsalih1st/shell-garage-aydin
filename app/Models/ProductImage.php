<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductImage extends Model
{
    use HasFactory;

    protected $primaryKey = "image_id";

    protected $fillable = [
        "image_id",
        "product_id",
        "image_url",
        "alt",
        "seq",
        "is_active"
    ];


}
