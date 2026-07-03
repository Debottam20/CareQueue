<?php

namespace App\Models;

use App\Models\Concerns\ReusesDeletedIds;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory, ReusesDeletedIds;

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'slot_duration',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'slot_duration' => 'integer',
    ];

    /**
     * Get the doctor that owns this time slot
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
