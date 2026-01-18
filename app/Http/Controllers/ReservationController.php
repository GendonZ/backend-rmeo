<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Patient;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['patient', 'patient.medical_history'])->orderBy('reservation_date', 'desc')->orderBy('reservation_time', 'desc')->get();
        $patients = Patient::all();
        return view('reservations.index', compact('reservations', 'patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'complaint' => 'nullable|string',
        ]);

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'complaint' => 'nullable|string',
            'status' => 'required|in:Pending,Confirmed,Completed,Cancelled',
            'blood_pressure' => 'nullable|string',
            'weight' => 'nullable|string',
            'height' => 'nullable|string',
        ]);

        $reservation->update($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}
