<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients_new', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->string('phone', 20);
            $table->timestamps();
        });

        if (Schema::hasTable('patients')) {
            $rows = DB::table('patients')
                ->join('users', 'patients.user_id', '=', 'users.id')
                ->select(
                    'patients.user_id',
                    'users.email',
                    'patients.phone',
                    'patients.created_at',
                    'patients.updated_at'
                )
                ->get();

            foreach ($rows as $row) {
                DB::table('patients_new')->insert([
                    'user_id' => $row->user_id,
                    'email' => $row->email,
                    'phone' => $row->phone,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }

            Schema::drop('patients');
        }

        Schema::rename('patients_new', 'patients');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('patients_old', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->timestamps();
        });

        $rows = DB::table('patients')->get();

        foreach ($rows as $row) {
            DB::table('patients_old')->insert([
                'user_id' => $row->user_id,
                'phone' => $row->phone,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        Schema::drop('patients');
        Schema::rename('patients_old', 'patients');
    }
};
