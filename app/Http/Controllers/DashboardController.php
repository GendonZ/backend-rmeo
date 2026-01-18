<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $totalRecords = MedicalRecord::count();
        $recentPatients = Patient::latest()->take(5)->get();

        return view('dashboard', compact('totalPatients', 'totalRecords', 'recentPatients'));
    }
}
