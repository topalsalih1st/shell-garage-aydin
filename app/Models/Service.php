<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Veritabanına kaydedilmesine izin verdiğimiz sütunlar
    protected $fillable = [
        'name',
        'price',
        'duration',
        'status'
    ];

    /**
     * Bu hizmete ait tüm randevuları getir (Tersi İlişki)
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'service_id');
    }
}