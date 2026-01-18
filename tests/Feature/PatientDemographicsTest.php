<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PatientDemographicsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_create_patient_with_demographics()
    {
        $response = $this->post('/patients', [
            'name' => 'John Doe',
            'gender' => 'male',
            'marital_status' => 'Single',
            'religion' => 'Protestant',
            'occupation' => 'Engineer',
            'email' => 'john@example.com',
            'phone' => '1234567890',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('patients', [
            'name' => 'John Doe',
            'marital_status' => 'Single',
            'religion' => 'Protestant',
        ]);
    }

    public function test_can_update_patient_demographics()
    {
        $patient = Patient::create([
            'name' => 'Jane Doe',
            'gender' => 'female',
            'marital_status' => 'Single',
            'religion' => 'Catholic',
        ]);

        $response = $this->put("/patients/{$patient->id}", [
            'name' => 'Jane Smith',
            'gender' => 'female',
            'marital_status' => 'Married',
            'religion' => 'Catholic',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'marital_status' => 'Married',
        ]);
    }
}
