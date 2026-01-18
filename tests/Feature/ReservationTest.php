<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_view_reservations_page()
    {
        $response = $this->get('/reservations');
        $response->assertStatus(200);
        $response->assertSee('Reservasi Pasien');
    }

    public function test_can_create_reservation()
    {
        $patient = Patient::create([
            'name' => 'Test Patient',
            'gender' => 'male',
            'phone' => '08123456789'
        ]);

        $response = $this->post('/reservations', [
            'patient_id' => $patient->id,
            'reservation_date' => '2026-01-20',
            'reservation_time' => '10:00',
            'complaint' => 'Test Complaint'
        ]);

        $response->assertRedirect('/reservations');
        
        $this->assertDatabaseHas('reservations', [
            'patient_id' => $patient->id,
            'complaint' => 'Test Complaint'
        ]);

        // Cleanup
        Reservation::where('patient_id', $patient->id)->delete();
        $patient->delete();
    }

    public function test_can_update_reservation()
    {
        $patient = Patient::create([
            'name' => 'Test Patient Update',
            'gender' => 'female',
        ]);

        $reservation = Reservation::create([
            'patient_id' => $patient->id,
            'reservation_date' => '2026-01-21',
            'reservation_time' => '11:00',
            'complaint' => 'Original Complaint',
            'status' => 'Pending'
        ]);

        $response = $this->patch("/reservations/{$reservation->id}", [
            'reservation_date' => '2026-01-22',
            'reservation_time' => '12:00',
            'complaint' => 'Updated Complaint',
            'status' => 'Confirmed'
        ]);

        $response->assertRedirect('/reservations');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'reservation_date' => '2026-01-22',
            'complaint' => 'Updated Complaint',
            'status' => 'Confirmed'
        ]);

        // Cleanup
        $reservation->delete();
        $patient->delete();
    }

    public function test_can_delete_reservation()
    {
        $patient = Patient::create([
            'name' => 'Test Patient Delete',
            'gender' => 'male',
        ]);

        $reservation = Reservation::create([
            'patient_id' => $patient->id,
            'reservation_date' => '2026-01-23',
            'reservation_time' => '13:00',
            'complaint' => 'To be deleted',
            'status' => 'Pending'
        ]);

        $response = $this->delete("/reservations/{$reservation->id}");
        $response->assertRedirect('/reservations');

        $this->assertDatabaseMissing('reservations', [
            'id' => $reservation->id
        ]);

        $patient->delete();
    }
}
