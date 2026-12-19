<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Veritabanına toplu kayıt yapabilmek için gerekli alanlar
    protected $fillable = [
        'appointment_token',
        'member_id',
        'service_id',
        'customer_name',
        'customer_phone',
        'vehicle_make',
        'vehicle_model',
        'plate_number',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'notes'
    ];

    /**
     * Randevunun sahibi olan kullanıcıya bağlan (İlişki)
     */
    public function user()
    {
        // member_id sütununu kullanarak Users tablosundaki user_id'ye bağlan
        return $this->belongsTo(User::class, 'member_id', 'user_id');
    }

    /**
     * Randevuya ait hizmete bağlan (İlişki)
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}