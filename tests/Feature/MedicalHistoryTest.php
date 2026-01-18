<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MedicalHistoryTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_can_add_medical_record_with_history_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $patient = Patient::create([
            'name' => 'History Test Patient',
            'gender' => 'female',
        ]);

        // Create initial medical history for patient (usually done on create, but ensuring it exists)
        $patient->medical_history()->create([]);

        $response = $this->post("/patients/{$patient->id}/records", [
            'diagnosis' => 'Flu',
            'treatment' => 'Rest',
        ]);

        $response->assertRedirect();
        
        // 1. Verify Medical Record created
        $this->assertDatabaseHas('medical_records', [
            'patient_id' => $patient->id,
            'diagnosis' => 'Flu',
            'treatment' => 'Rest'
        ]);


        // Cleanup
        $patient->medical_history()->delete();
        $patient->medical_records()->delete();
        $patient->delete();
    }
}
