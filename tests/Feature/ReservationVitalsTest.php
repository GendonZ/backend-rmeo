<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReservationVitalsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_update_reservation_vitals()
    {
        $patient = Patient::create([
            'name' => 'Vitals Test Patient',
            'gender' => 'male',
        ]);

        $reservation = Reservation::create([
            'patient_id' => $patient->id,
            'reservation_date' => '2026-01-20',
            'reservation_time' => '10:00',
            'status' => 'Pending'
        ]);

        $response = $this->patch("/reservations/{$reservation->id}", [
            'reservation_date' => '2026-01-20',
            'reservation_time' => '10:00',
            'status' => 'Pending',
            'blood_pressure' => '120/80',
            'weight' => '75',
            'height' => '175',
        ]);

        $response->assertRedirect('/reservations');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'blood_pressure' => '120/80',
            'weight' => '75',
            'height' => '175',
        ]);
    }
}
