<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'address_id',
        'code',
        'total_amount',
        'payment_method',
        'status',
        'card_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Sipariş ürün detayları ilişkisi (tablo adın order_details veya order_items ise)
  

    // Adres ilişkisi
    public function address()
    {
    return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }
}