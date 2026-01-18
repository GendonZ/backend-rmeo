<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'diagnosis',
        'treatment',
        'notes',
        'odontogram_data',
        'next_action',
        'blood_pressure',
        'weight',
        'height',
        'heart_disease',
        'diabetes',
        'haemophilia',
        'hepatitis',
        'gastritis',
        'other_diseases',
    ];

    protected $casts = [
        'odontogram_data' => 'array',
        'heart_disease' => 'boolean',
        'diabetes' => 'boolean',
        'haemophilia' => 'boolean',
        'hepatitis' => 'boolean',
        'gastritis' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
