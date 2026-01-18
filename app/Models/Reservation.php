<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'patient_id',
        'reservation_date',
        'reservation_time',
        'complaint',
        'status',
        'blood_pressure',
        'weight',
        'height',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
