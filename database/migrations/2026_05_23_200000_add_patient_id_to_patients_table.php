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
        if (Schema::hasColumn('patients', 'patient_id')) {
            return;
        }

        Schema::dropIfExists('patients_new');

        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign('patients_new_user_id_foreign');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropPrimary(['user_id']);
        });

        DB::statement('ALTER TABLE patients ADD patient_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');

        Schema::table('patients', function (Blueprint $table) {
            $table->unique('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('patients', 'patient_id')) {
            return;
        }

        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id']);
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('patient_id');
            $table->primary('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
