<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create Roles
        User::factory()->create([
             'name' => 'Administrator',
             'email' => 'admin@example.com',
             'role' => 'admin',
             'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Dr. Smith',
            'email' => 'doctor@example.com',
            'role' => 'doctor',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
             'name' => 'Staff Member',
             'email' => 'staff@example.com',
             'role' => 'staff',
             'password' => bcrypt('password'),
        ]);

        \App\Models\Patient::create([
             'name' => 'John Doe',
             'email' => 'john@example.com',
             'phone' => '1234567890',
             'date_of_birth' => '1990-01-01',
             'gender' => 'male',
             'address' => '123 Main St',
        ]);
        
        \App\Models\Patient::create([
             'name' => 'Jane Smith',
             'email' => 'jane@example.com',
             'phone' => '0987654321',
             'date_of_birth' => '1985-05-15',
             'gender' => 'female',
             'address' => '456 Elm St',
        ]);
        
        // Add more dummy patients
        for ($i = 0; $i < 8; $i++) {
            \App\Models\Patient::create([
                'name' => 'Patient ' . ($i + 3),
                'email' => 'patient' . ($i + 3) . '@example.com',
                'phone' => '555000' . $i,
                'date_of_birth' => '2000-01-01',
                'gender' => $i % 2 == 0 ? 'male' : 'female',
                'address' => '789 Oak St',
            ]);
        }
    }
}
