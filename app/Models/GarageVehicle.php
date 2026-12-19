<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GarageVehicle extends Model
{
    use HasFactory;

    // Tablo adı (varsayılanı garage_vehicles)
    protected $table = 'garage_vehicles';

    // Birincil anahtar sütunumuz
    protected $primaryKey = 'vehicle_id';

    // Toplu atamaya izin verilen alanlar
    protected $fillable = [
        'user_id',
        'plate',
        'brand',
        'model',
        'engine_id',
        'year',
        'engine',
        'vin',
        'is_active',
    ];

    // Bu aracın ait olduğu kullanıcı ilişkisi
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}