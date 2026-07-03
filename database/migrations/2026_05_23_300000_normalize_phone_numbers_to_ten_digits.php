<?php

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $demoPhones = [
            'sunita.ghosh@hospital.com' => '9876543210',
            'vikram.das@hospital.com' => '9876543211',
            'anjali.mukherjee@hospital.com' => '9876543212',
        ];

        foreach ($demoPhones as $email => $phone) {
            Doctor::where('email', $email)->update(['phone' => $phone]);
        }

        Doctor::all()->each(function (Doctor $doctor) {
            if ($doctor->phone) {
                $digits = preg_replace('/\D/', '', $doctor->phone);
                $normalized = strlen($digits) >= 10 ? substr($digits, -10) : $digits;
                if ($normalized !== $doctor->phone && strlen($normalized) === 10) {
                    $doctor->update(['phone' => $normalized]);
                }
            }
        });

        Patient::all()->each(function (Patient $patient) {
            if ($patient->phone !== '') {
                $digits = preg_replace('/\D/', '', $patient->phone);
                $normalized = strlen($digits) >= 10 ? substr($digits, -10) : $digits;
                if (strlen($normalized) === 10) {
                    $patient->update(['phone' => $normalized]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
