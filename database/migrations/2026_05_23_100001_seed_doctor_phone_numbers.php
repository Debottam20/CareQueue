<?php

use App\Models\Doctor;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('doctors', 'phone')) {
            Schema::table('doctors', function (Blueprint $table) {
                $table->string('phone')->nullable()->after('specialization');
            });
        }

        $demoPhones = [
            'sunita.ghosh@hospital.com' => '9876543210',
            'vikram.das@hospital.com' => '9876543211',
            'anjali.mukherjee@hospital.com' => '9876543212',
        ];

        foreach ($demoPhones as $email => $phone) {
            Doctor::where('email', $email)->update(['phone' => $phone]);
        }

        $fallbackPhones = ['9876543210', '9876543211', '9876543212'];
        $doctorsWithoutPhone = Doctor::whereNull('phone')->orWhere('phone', '')->orderBy('id')->get();

        foreach ($doctorsWithoutPhone as $index => $doctor) {
            $doctor->update([
                'phone' => $fallbackPhones[$index % count($fallbackPhones)],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Phone column remains; only seeded values would need manual revert.
    }
};
