<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientMedicalHistory extends Model
{
    protected $fillable = [
        'patient_id',
        'blood_type',
        'blood_pressure',
        'weight',
        'height',
        'heart_disease',
        'diabetes',
        'haemophilia',
        'hepatitis',
        'gastritis',
        'other_diseases',
        'allergy_medicine',
        'allergy_food',
    ];

    protected $casts = [
        'heart_disease' => 'boolean',
        'diabetes' => 'boolean',
        'haemophilia' => 'boolean',
        'hepatitis' => 'boolean',
        'gastritis' => 'boolean',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
