<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PatientVitalsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_create_patient_with_vitals()
    {
        $response = $this->post('/patients', [
            'name' => 'John Doe',
            'gender' => 'male',
            'blood_pressure' => '120/80',
            'weight' => '70.5',
            'height' => '175',
        ]);

        $response->assertRedirect();
        
        $patient = Patient::where('name', 'John Doe')->first();
        $this->assertNotNull($patient);
        
        $this->assertDatabaseHas('patient_medical_histories', [
            'patient_id' => $patient->id,
            'blood_pressure' => '120/80',
            'weight' => '70.5',
            'height' => '175',
        ]);
    }
}
