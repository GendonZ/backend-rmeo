<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appSettings['clinic_name'] }} - Medical Records</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen flex">
    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Medical Records</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-medium">Date</th>
                        <th class="px-6 py-4 font-medium">Patient</th>
                        <th class="px-6 py-4 font-medium">Diagnosis</th>
                        <th class="px-6 py-4 font-medium">Treatment</th>
                        <th class="px-6 py-4 font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($records as $record)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $record->created_at->format('M d, Y') }}
                            <br><span class="text-xs text-gray-400">{{ $record->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $record->patient->name }}</div>
                            <div class="text-xs text-gray-500">#{{ $record->patient->id }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ Str::limit($record->diagnosis, 30) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($record->treatment, 30) }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('patients.show', $record->patient_id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View Patient</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-gray-100">
                {{ $records->links() }}
            </div>
        </div>
    </main>
</body>
</html>
