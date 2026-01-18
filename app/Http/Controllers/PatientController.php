<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest()->paginate(10)->withQueryString();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'nullable|string|unique:patients,nik',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'place_of_birth' => 'nullable|string',
            'gender' => 'required|in:male,female',
            'marital_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'occupation' => 'nullable|string',
            'address' => 'nullable|string',
            'office_address' => 'nullable|string',
            // Medical History Validation
            'blood_type' => 'nullable|string|max:5',
            'blood_pressure' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'heart_disease' => 'nullable|boolean',
            'diabetes' => 'nullable|boolean',
            'haemophilia' => 'nullable|boolean',
            'hepatitis' => 'nullable|boolean',
            'gastritis' => 'nullable|boolean',
            'other_diseases' => 'nullable|string',
            'allergy_medicine' => 'nullable|string',
            'allergy_food' => 'nullable|string',
        ]);

        $patientData = collect($validated)->except([
            'blood_type', 'blood_pressure', 'weight', 'height', 'heart_disease', 'diabetes', 
            'haemophilia', 'hepatitis', 'gastritis', 'other_diseases', 
            'allergy_medicine', 'allergy_food'
        ])->toArray();

        $patient = Patient::create($patientData);

        // Create Medical History
        $medicalHistoryData = collect($validated)->only([
            'blood_type', 'blood_pressure', 'weight', 'height', 'heart_disease', 'diabetes', 
            'haemophilia', 'hepatitis', 'gastritis', 'other_diseases', 
            'allergy_medicine', 'allergy_food'
        ])->toArray();

        // Convert boolean fields
        foreach (['heart_disease', 'diabetes', 'haemophilia', 'hepatitis', 'gastritis'] as $field) {
            $medicalHistoryData[$field] = $request->has($field);
        }

        $patient->medical_history()->create($medicalHistoryData);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient created successfully.');
    }

    public function show($id)
    {
        $patient = Patient::with(['medical_records' => function($query) {
            $query->latest();
        }])->findOrFail($id);

        $latestRecord = $patient->medical_records()
            ->whereNotNull('odontogram_data')
            ->latest()
            ->first();

        $latestOdontogram = $latestRecord ? $latestRecord->odontogram_data : [];

        return view('patients.show', compact('patient', 'latestOdontogram'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'nullable|string|unique:patients,nik,' . $patient->id,
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'place_of_birth' => 'nullable|string',
            'gender' => 'required|in:male,female',
            'marital_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'occupation' => 'nullable|string',
            'address' => 'nullable|string',
            'office_address' => 'nullable|string',
             // Medical History Validation
            'blood_type' => 'nullable|string|max:5',
            'blood_pressure' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'heart_disease' => 'nullable|boolean',
            'diabetes' => 'nullable|boolean',
            'haemophilia' => 'nullable|boolean',
            'hepatitis' => 'nullable|boolean',
            'gastritis' => 'nullable|boolean',
            'other_diseases' => 'nullable|string',
            'allergy_medicine' => 'nullable|string',
            'allergy_food' => 'nullable|string',
        ]);

        $patientData = collect($validated)->except([
            'blood_type', 'blood_pressure', 'weight', 'height', 'heart_disease', 'diabetes', 
            'haemophilia', 'hepatitis', 'gastritis', 'other_diseases', 
            'allergy_medicine', 'allergy_food'
        ])->toArray();

        $patient->update($patientData);

        // Update Medical History
        $medicalHistoryData = collect($validated)->only([
            'blood_type', 'blood_pressure', 'weight', 'height', 'heart_disease', 'diabetes', 
            'haemophilia', 'hepatitis', 'gastritis', 'other_diseases', 
            'allergy_medicine', 'allergy_food'
        ])->toArray();

         // Convert boolean fields - explicitly check for presence in request for checkboxes
        foreach (['heart_disease', 'diabetes', 'haemophilia', 'hepatitis', 'gastritis'] as $field) {
            $medicalHistoryData[$field] = $request->has($field);
        }

        $patient->medical_history()->updateOrCreate(
            ['patient_id' => $patient->id],
            $medicalHistoryData
        );

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }

    public function storeRecord(Request $request, $id)
    {
        $request->validate([
            'diagnosis' => 'required',
            'treatment' => 'required',
            'odontogram_data' => 'nullable|json',
            'next_action' => 'nullable|string',
            'odontogram_data' => 'nullable|json',
            'next_action' => 'nullable|string',
            // Vitals moved to Reservation
            'heart_disease' => 'nullable|boolean',
            'diabetes' => 'nullable|boolean',
            'haemophilia' => 'nullable|boolean',
            'hepatitis' => 'nullable|boolean',
            'gastritis' => 'nullable|boolean',
            'other_diseases' => 'nullable|string',
        ]);

        $patient = Patient::findOrFail($id);
        
        // Decode JSON if it's a string, or use as is if array (Laravel handles casts)
        $odontogramData = $request->odontogram_data ? json_decode($request->odontogram_data, true) : null;

        $patient->medical_records()->create([
            'doctor_id' => auth()->id(),
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment,
            'notes' => $request->notes,
            'odontogram_data' => $odontogramData,
            'next_action' => $request->next_action,
            'odontogram_data' => $odontogramData,
            'next_action' => $request->next_action,
            // Vitals moved to Reservation
            'heart_disease' => $request->has('heart_disease'),
            'diabetes' => $request->has('diabetes'),
            'haemophilia' => $request->has('haemophilia'),
            'hepatitis' => $request->has('hepatitis'),
            'gastritis' => $request->has('gastritis'),
            'other_diseases' => $request->other_diseases,
        ]);

        // Update the patient's primary medical history as well
        $patient->medical_history()->update([
            'blood_pressure' => $request->blood_pressure,
            'heart_disease' => $request->has('heart_disease'),
            'diabetes' => $request->has('diabetes'),
            'haemophilia' => $request->has('haemophilia'),
            'hepatitis' => $request->has('hepatitis'),
            'gastritis' => $request->has('gastritis'),
            'other_diseases' => $request->other_diseases,
        ]);

        return back()->with('success', 'Medical record added successfully.');
    }
}
