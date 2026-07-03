<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password@admin'),
            'role' => 'admin',
        ]);

        // Create Sample Doctors
        $doctor1 = Doctor::create([
            'name' => 'Sunita Ghosh',
            'email' => 'sunita.ghosh@hospital.com',
            'specialization' => 'Cardiologist',
            'phone' => '9876543210',
            'bio' => 'Experienced cardiologist with 15 years of practice.',
            'is_active' => true,
        ]);

        $doctor2 = Doctor::create([
            'name' => 'Vikram Das',
            'email' => 'vikram.das@hospital.com',
            'specialization' => 'Pediatrician',
            'phone' => '9876543211',
            'bio' => 'Specialist in child healthcare and development.',
            'is_active' => true,
        ]);

        $doctor3 = Doctor::create([
            'name' => 'Anjali Mukherjee',
            'email' => 'anjali.mukherjee@hospital.com',
            'specialization' => 'Dermatologist',
            'phone' => '9876543212',
            'bio' => 'Expert in skin conditions and cosmetic procedures.',
            'is_active' => true,
        ]);

        // Create Time Slots for Doctor 1 (Monday to Friday, 9 AM - 5 PM)
        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        foreach ($weekdays as $day) {
            TimeSlot::create([
                'doctor_id' => $doctor1->id,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);

            TimeSlot::create([
                'doctor_id' => $doctor1->id,
                'day_of_week' => $day,
                'start_time' => '14:00:00',
                'end_time' => '17:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);
        }

        // Create Time Slots for Doctor 2 (Monday, Wednesday, Friday)
        $selectedDays = ['Monday', 'Wednesday', 'Friday'];
        foreach ($selectedDays as $day) {
            TimeSlot::create([
                'doctor_id' => $doctor2->id,
                'day_of_week' => $day,
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);

            TimeSlot::create([
                'doctor_id' => $doctor2->id,
                'day_of_week' => $day,
                'start_time' => '15:00:00',
                'end_time' => '18:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);
        }

        // Create Time Slots for Doctor 3 (Tuesday, Thursday, Saturday)
        $selectedDays2 = ['Tuesday', 'Thursday', 'Saturday'];
        foreach ($selectedDays2 as $day) {
            TimeSlot::create([
                'doctor_id' => $doctor3->id,
                'day_of_week' => $day,
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);

            TimeSlot::create([
                'doctor_id' => $doctor3->id,
                'day_of_week' => $day,
                'start_time' => '13:00:00',
                'end_time' => '16:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);
        }
    }
}
