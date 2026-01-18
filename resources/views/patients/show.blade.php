<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appSettings['clinic_name'] }} - Patient: {{ $patient->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
    <style>
        .tooth-hover:hover { fill: #e0e7ff; cursor: pointer; }
        .tooth-selected { fill: #c7d2fe; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $patient->name }}</h1>
                    <p class="text-gray-500 text-sm">Patient ID: #{{ $patient->id }}</p>
                </div>
                <button class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Back to List</button>
            </div>

            <div class="grid grid-cols-3 gap-6" x-data="odontogram">
                <!-- Left: Patient Info & Odontogram -->
                <div class="col-span-2 space-y-6">
                    <!-- Patient Details -->
                    <!-- Patient Details -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Patient Information</h3>
                            <a href="{{ route('patients.edit', $patient) }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Edit Details</a>
                        </div>
                        <div class="grid grid-cols-2 gap-y-4 gap-x-8 text-sm">
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Full Name</span> <span class="font-semibold text-gray-900 text-base">{{ $patient->name }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">NIK</span> <span class="font-medium text-gray-800">{{ $patient->nik ?? '-' }}</span></div>
                            
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Gender</span> <span class="font-medium text-gray-800 capitalize">{{ $patient->gender }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Marital Status</span> <span class="font-medium text-gray-800">{{ $patient->marital_status ?? '-' }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Religion</span> <span class="font-medium text-gray-800">{{ $patient->religion ?? '-' }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Occupation</span> <span class="font-medium text-gray-800">{{ $patient->occupation ?? '-' }}</span></div>

                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Place & Date of Birth</span> <span class="font-medium text-gray-800">{{ $patient->place_of_birth ?? '' }} {{ $patient->place_of_birth && $patient->date_of_birth ? ',' : '' }} {{ $patient->date_of_birth }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Age</span> <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} Years</span></div>

                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Phone</span> <span class="font-medium text-gray-800">{{ $patient->phone ?? '-' }}</span></div>
                            <div><span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Email</span> <span class="font-medium text-gray-800">{{ $patient->email ?? '-' }}</span></div>
                            
                            <div class="col-span-2 border-t border-gray-100 pt-3 mt-1">
                                <span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Home Address</span> 
                                <span class="font-medium text-gray-800">{{ $patient->address ?? '-' }}</span>
                            </div>
                            <div class="col-span-2">
                                <span class="text-gray-500 block text-xs uppercase tracking-wide mb-1">Office Address</span> 
                                <span class="font-medium text-gray-800">{{ $patient->office_address ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- General Medical History -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">General Medical History</h3>
                        @if($patient->medical_history)
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Blood Type</span>
                                    <span class="font-bold text-gray-800">{{ $patient->medical_history->blood_type ?? '-' }}</span>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Blood Pressure</span>
                                    <span class="font-bold text-gray-800">{{ $patient->medical_history->blood_pressure ?? '-' }}</span>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Weight (kg)</span>
                                    <span class="font-bold text-gray-800">{{ $patient->medical_history->weight ?? '-' }}</span>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Height (cm)</span>
                                    <span class="font-bold text-gray-800">{{ $patient->medical_history->height ?? '-' }}</span>
                                </div>
                            </div>
                            
                            <div class="mb-6">
                                <span class="text-xs text-gray-500 uppercase block mb-2">Conditions</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['heart_disease', 'diabetes', 'haemophilia', 'hepatitis', 'gastritis'] as $condition)
                                        @if($patient->medical_history->$condition)
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold capitalize">{{ str_replace('_', ' ', $condition) }}</span>
                                        @endif
                                    @endforeach
                                    @if($patient->medical_history->other_diseases)
                                         <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold capitalize">{{ $patient->medical_history->other_diseases }}</span>
                                    @endif
                                    @if(!$patient->medical_history->heart_disease && !$patient->medical_history->diabetes && !$patient->medical_history->haemophilia && !$patient->medical_history->hepatitis && !$patient->medical_history->gastritis && !$patient->medical_history->other_diseases)
                                        <span class="text-sm text-gray-500 italic">No specific conditions recorded.</span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Medicine Allergies</span>
                                    <p class="font-medium text-gray-800">{{ $patient->medical_history->allergy_medicine ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 uppercase block mb-1">Food Allergies</span>
                                    <p class="font-medium text-gray-800">{{ $patient->medical_history->allergy_food ?? '-' }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 italic">No medical history data available.</p>
                        @endif
                    </div>

                    <!-- Odontogram -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Interactive Odontogram</h3>
                            <div class="flex gap-2">
                                <template x-for="tool in tools" :key="tool.id">
                                    <button @click="selectedTool = tool.id" 
                                        :class="{'bg-indigo-600 text-white': selectedTool === tool.id, 'bg-gray-100 text-gray-600': selectedTool !== tool.id}"
                                        class="px-3 py-1 rounded text-xs font-medium transition-colors" x-text="tool.label">
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Visualization Wrapper -->
                            @php
                                if (!function_exists('isAnterior')) {
                                    function isAnterior($t) {
                                        $lastDigit = $t % 10;
                                        return $lastDigit >= 1 && $lastDigit <= 3;
                                    }
                                }
                            @endphp
                             <!-- SVG Tooth Chart (FDI Standard + Deciduous) -->
                            <svg viewBox="0 0 810 380" class="w-full h-auto select-none">
                                <style>
                                    .surface { stroke: #334155; stroke-width: 0.5px; transition: fill 0.2s; }
                                    .surface:hover { opacity: 0.8; cursor: pointer; stroke: #000; stroke-width: 1px; }
                                    .tooth-label { font-size: 11px; fill: #1e293b; text-anchor: middle; font-weight: 700; }
                                    .midline-marker { fill: #000; }
                                </style>

                                <!-- —————————————————————————————————————————————————————————
                                     GUIDE & MIDLINE MARKERS
                                     ————————————————————————————————————————————————————————— -->
                                
                                <!-- Top Marker (Down Arrow) -->
                                <path d="M400,10 L410,10 L405,20 Z" class="midline-marker" />
                                
                                <!-- Center Marker (Double Arrow) -->
                                <g transform="translate(405, 160)">
                                    <path d="M-5,5 L5,5 L0,-5 Z" class="midline-marker" />
                                    <path d="M-5,15 L5,15 L0,25 Z" class="midline-marker" />
                                </g>
                                
                                <!-- Bottom Marker (Up Arrow) -->
                                <path d="M400,370 L410,370 L405,360 Z" class="midline-marker" />

                                <!-- —————————————————————————————————————————————————————————
                                     ROW 1: Permanent Upper (18-11 | 21-28)
                                     ————————————————————————————————————————————————————————— -->
                                
                                <!-- Q1: Permanent Upper Right (18-11) -->
                                @foreach([18,17,16,15,14,13,12,11] as $idx => $t)
                                    <g transform="translate({{ 45 + ($idx * 45) }}, 30)">
                                        <text x="20" y="-8" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- Q2: Permanent Upper Left (21-28) -->
                                @foreach([21,22,23,24,25,26,27,28] as $idx => $t)
                                    <g transform="translate({{ 405 + ($idx * 45) }}, 30)">
                                        <text x="20" y="-8" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- —————————————————————————————————————————————————————————
                                     ROW 2: Deciduous Upper (55-51 | 61-65)
                                     ————————————————————————————————————————————————————————— -->

                                <!-- Q5: Deciduous Upper Right (55-51) -->
                                @foreach([55,54,53,52,51] as $idx => $t)
                                    <g transform="translate({{ 180 + ($idx * 45) }}, 110)">
                                        <text x="20" y="-8" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- Q6: Deciduous Upper Left (61-65) -->
                                @foreach([61,62,63,64,65] as $idx => $t)
                                    <g transform="translate({{ 405 + ($idx * 45) }}, 110)">
                                        <text x="20" y="-8" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- —————————————————————————————————————————————————————————
                                     ROW 3: Deciduous Lower (85-81 | 71-75)
                                     ————————————————————————————————————————————————————————— -->

                                <!-- Q8: Deciduous Lower Right (85-81) -->
                                @foreach([85,84,83,82,81] as $idx => $t)
                                    <g transform="translate({{ 180 + ($idx * 45) }}, 210)">
                                        <text x="20" y="55" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- Q7: Deciduous Lower Left (71-75) -->
                                @foreach([71,72,73,74,75] as $idx => $t)
                                    <g transform="translate({{ 405 + ($idx * 45) }}, 210)">
                                        <text x="20" y="55" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- —————————————————————————————————————————————————————————
                                     ROW 4: Permanent Lower (48-41 | 31-38)
                                     ————————————————————————————————————————————————————————— -->

                                <!-- Q4: Permanent Lower Right (48-41) -->
                                @foreach([48,47,46,45,44,43,42,41] as $idx => $t)
                                    <g transform="translate({{ 45 + ($idx * 45) }}, 290)">
                                        <text x="20" y="55" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach

                                <!-- Q3: Permanent Lower Left (31-38) -->
                                @foreach([31,32,33,34,35,36,37,38] as $idx => $t)
                                    <g transform="translate({{ 405 + ($idx * 45) }}, 290)">
                                        <text x="20" y="55" class="tooth-label">{{ $t }}</text>
                                        <g>
                                            @if(isAnterior($t))
                                                <path d="M0,0 L40,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L20,20 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @else
                                                <rect x="12" y="12" width="16" height="16" class="surface" :fill="getSurfaceColor({{ $t }}, 'O')" @click="toggleSurface({{ $t }}, 'O')" />
                                                <path d="M0,0 L40,0 L28,12 L12,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'L')" @click="toggleSurface({{ $t }}, 'L')" />
                                                <path d="M40,0 L40,40 L28,28 L28,12 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'D')" @click="toggleSurface({{ $t }}, 'D')" />
                                                <path d="M40,40 L0,40 L12,28 L28,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'V')" @click="toggleSurface({{ $t }}, 'V')" />
                                                <path d="M0,40 L0,0 L12,12 L12,28 Z" class="surface" :fill="getSurfaceColor({{ $t }}, 'M')" @click="toggleSurface({{ $t }}, 'M')" />
                                            @endif
                                            <path d="M0,0 L40,40 M40,0 L0,40" stroke="black" stroke-width="2" x-show="isMissing({{ $t }})" />
                                        </g>
                                    </g>
                                @endforeach
                            </svg>

                        <!-- Guide Section -->
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-100">
                             <h4 class="font-semibold text-blue-900 mb-2">Guide to Odontogram</h4>
                             <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                                 <li>Select a condition tool (e.g., Caries, Missing) from the top right.</li>
                                 <li>Click on a tooth to apply the condition.</li>
                                 <li>Use "Healthy" to reset a tooth.</li>
                                 <li>The state is automatically saved when submitting the medical record.</li>
                             </ul>
                        </div>

                        <!-- Hidden Input for Form Submission -->
                        <input type="hidden" name="odontogram_json" :value="JSON.stringify(teethState)" form="medical-record-form">
                    </div>

                    <!-- History (Moved here) -->
                    <div class="mt-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-3">Medical History</h3>
                        <div class="space-y-3">
                            @forelse($patient->medical_records as $record)
                                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            <p class="text-xs text-gray-500 font-medium">{{ $record->created_at->format('M d, Y H:i') }}</p>
                                            @if($record->doctor)
                                                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded uppercase tracking-wider">{{ $record->doctor->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Diagnosis</p>
                                            <p class="font-bold text-gray-800">{{ $record->diagnosis }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Treatment</p>
                                            <p class="text-sm text-gray-600">{{ $record->treatment }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($record->odontogram_data && count($record->odontogram_data) > 0)
                                        <div class="mt-3 p-3 bg-slate-50 rounded-lg border border-slate-100">
                                            <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wide">Odontogram</p>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($record->odontogram_data as $key => $condition)
                                                    @php
                                                        $parts = explode('_', $key);
                                                        $tooth = $parts[0];
                                                        $part = $parts[1] ?? 'unknown';
                                                        $isWhole = $part === 'whole';
                                                        
                                                        // Mapping for labels
                                                        $surfaceLabels = [
                                                            'O' => 'Occlusal',
                                                            'M' => 'Mesial',
                                                            'D' => 'Distal',
                                                            'V' => 'Vestibular',
                                                            'L' => 'Lingual',
                                                            'whole' => 'Missing'
                                                        ];
                                                        $partLabel = $surfaceLabels[$part] ?? $part;
                                                    @endphp
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-white border border-gray-200 rounded-md shadow-sm">
                                                        <span class="font-bold text-gray-800 text-xs">#{{ $tooth }}</span>
                                                        @if(!$isWhole)
                                                          <span class="text-gray-400 text-[10px] uppercase font-bold">{{ $part }}</span>
                                                        @endif
                                                        <div class="w-1.5 h-1.5 rounded-full" 
                                                             style="background-color: {{ match($condition) {
                                                                 'caries' => '#ef4444',
                                                                 'amalgam' => '#000000',
                                                                 'composite' => '#10b981',
                                                                 'fissure' => '#f472b6',
                                                                 'crown' => '#fcd34d',
                                                                 default => 'gray'
                                                             } }};"></div>
                                                        <span class="capitalize text-gray-600 text-xs font-medium">
                                                            {{ ucfirst($condition) }}
                                                        </span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($record->next_action)
                                        <div class="mt-3 pt-3 border-t border-gray-100 flex gap-2">
                                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Next Action:</span>
                                            <span class="text-sm text-gray-700">{{ $record->next_action }}</span>
                                        </div>
                                    @endif

                                    <!-- Vitals & History snapshot -->
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @if($record->blood_pressure)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-medium">BP: {{ $record->blood_pressure }}</span>
                                        @endif
                                        @if($record->weight)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-medium">WT: {{ $record->weight }}kg</span>
                                        @endif
                                        @if($record->height)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-medium">HT: {{ $record->height }}cm</span>
                                        @endif
                                        @if($record->heart_disease) <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold">Heart</span> @endif
                                        @if($record->diabetes) <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold">Diabetes</span> @endif
                                        @if($record->haemophilia) <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold">Haemophilia</span> @endif
                                        @if($record->hepatitis) <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold">Hepatitis</span> @endif
                                        @if($record->gastritis) <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold">Gastritis</span> @endif
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white p-8 rounded-xl border border-gray-100 text-center">
                                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-50 mb-3">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">No medical history found.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: Add Record Form -->
                <div class="col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Add Medical Record</h3>
                        @if(session('success'))
                            <div class="mb-4 p-3 bg-green-100 text-green-700 text-sm rounded-lg">{{ session('success') }}</div>
                        @endif
                        <form id="medical-record-form" method="POST" action="{{ route('patients.records.store', $patient->id) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis</label>
                                <input type="text" name="diagnosis" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" required placeholder="e.g. Acute Pulpitis">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Treatment</label>
                                <textarea name="treatment" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" required placeholder="Description of procedure"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                                <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" placeholder="Additional observations"></textarea>
                            </div>
                            <!-- General Condition (Vitals) moved to Reservation -->
                            <!-- <div class="pt-4 border-t border-gray-100">
                                <h4 class="text-sm font-bold text-gray-800 mb-3">General Condition (Vitals)</h4>
                                <p class="text-xs text-gray-500 italic">Vitals are now managed via Reservations.</p>
                            </div> -->

                            <!-- Medical History Updates removed -->

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Next Action</label>
                                <textarea name="next_action" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" placeholder="Recommendation for next visit"></textarea>
                            </div>
                            <!-- Helper input will be populated by AlpineJS -->
                            <input type="hidden" name="odontogram_data" :value="JSON.stringify(teethState)">
                            
                            <button type="submit" class="w-full py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                Save Record
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('odontogram', () => ({
                selectedTool: 'healthy',
                teethState: {}, // Key: "18_O", Value: "caries" | Key: "18_whole", Value: "missing"
                tools: [
                    { id: 'healthy', label: 'Healthy (Reset)', color: 'white' },
                    { id: 'caries', label: 'Caries (Red)', color: '#ef4444' }, // Red
                    { id: 'amalgam', label: 'Amalgam (Black)', color: '#000000' }, // Black
                    { id: 'composite', label: 'Composite (Green)', color: '#10b981' }, // Green
                    { id: 'fissure', label: 'Sealant (Pink)', color: '#f472b6' }, // Pink
                    { id: 'missing', label: 'Missing (X)', color: 'gray' },
                    { id: 'crown', label: 'Crown (♔)', color: '#fcd34d' } // Yellow
                ],
                init() {
                   this.teethState = @json($latestOdontogram) || {};
                },
                toggleSurface(toothNum, surface) {
                    let key = `${toothNum}_${surface}`;
                    
                    if (this.selectedTool === 'missing') {
                         let wholeKey = `${toothNum}_whole`;
                         if (this.teethState[wholeKey] === 'missing') {
                             delete this.teethState[wholeKey];
                         } else {
                             this.teethState[wholeKey] = 'missing';
                             // Clear individual surfaces if marked missing? Optional.
                         }
                    } 
                    else if (this.selectedTool === 'healthy') {
                        delete this.teethState[key];
                        delete this.teethState[`${toothNum}_whole`]; // Also reset whole status
                    } 
                    else {
                        this.teethState[key] = this.selectedTool;
                        delete this.teethState[`${toothNum}_whole`]; // Remove missing if adding surface
                    }
                    this.teethState = { ...this.teethState };
                },
                getSurfaceColor(toothNum, surface) {
                    // Check if whole tooth is missing first
                    if (this.teethState[`${toothNum}_whole`] === 'missing') return 'white'; // Background stays white, X overlay handles it

                    let key = `${toothNum}_${surface}`;
                    let condition = this.teethState[key];
                    let tool = this.tools.find(t => t.id === condition);
                    return tool ? tool.color : 'white';
                },
                isMissing(toothNum) {
                    return this.teethState[`${toothNum}_whole`] === 'missing';
                },
                getOdontogramSummary() {
                    let summary = [];
                    // Group by tooth
                    let toothData = {};
                    
                    for (let [key, condition] of Object.entries(this.teethState)) {
                        let [tooth, part] = key.split('_');
                        if (!toothData[tooth]) toothData[tooth] = [];
                        toothData[tooth].push(`${part}: ${condition}`);
                    }
                    return toothData;
                }
            }));
        });
    </script>
</body>
</html>
