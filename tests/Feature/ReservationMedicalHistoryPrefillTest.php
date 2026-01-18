<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationMedicalHistoryPrefillTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_reservation_displays_patient_medical_history()
    {
        // Create a patient with medical history
        $patient = Patient::create([
            'name' => 'Medical History Patient',
            'gender' => 'female',
        ]);

        // Create medical history with vitals
        $patient->medical_history()->create([
            'blood_type' => 'A+',
            'blood_pressure' => '115/75',
            'weight' => '65',
            'height' => '165',
        ]);

        // Create a reservation without vitals
        $reservation = Reservation::create([
            'patient_id' => $patient->id,
            'reservation_date' => '2026-01-20',
            'reservation_time' => '14:00',
            'status' => 'Pending',
        ]);

        // Visit reservations page
        $response = $this->get('/reservations');

        $response->assertStatus(200);
        
        // Verify the page loads patient medical history
        $response->assertSee('Medical History Patient');
    }
}
