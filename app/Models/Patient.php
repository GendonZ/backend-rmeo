<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'nik',
        'email',
        'phone',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'occupation',
        'marital_status',
        'religion',
        'address',
        'office_address',
    ];

    public function medical_history()
    {
        return $this->hasOne(PatientMedicalHistory::class);
    }

    public function medical_records()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
