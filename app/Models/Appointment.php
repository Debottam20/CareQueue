<?php

namespace App\Models;

use App\Models\Concerns\ReusesDeletedIds;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Appointment extends Model
{
    use HasFactory, ReusesDeletedIds;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    /**
     * Get the user (patient) for this appointment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the doctor for this appointment
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get formatted appointment time
     */
    public function getFormattedTimeAttribute()
    {
        return date('h:i A', strtotime($this->appointment_time));
    }

    /**
     * Get formatted appointment date
     */
    public function getFormattedDateAttribute()
    {
        return $this->appointment_date->format('M d, Y');
    }

    /**
     * Scope appointments whose scheduled time (plus slot duration) has passed.
     */
    public function scopePastDue(Builder $query, int $slotDurationMinutes = 30): Builder
    {
        $cutoff = now()->subMinutes($slotDurationMinutes)->format('Y-m-d H:i:s');
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            return $query->whereRaw(
                "datetime(appointment_date || ' ' || appointment_time) <= ?",
                [$cutoff]
            );
        }

        return $query->whereRaw(
            'TIMESTAMP(appointment_date, appointment_time) <= ?',
            [$cutoff]
        );
    }

    /**
     * Mark confirmed/pending appointments as completed once their time slot has ended.
     */
    public static function markPastAsCompleted(int $slotDurationMinutes = 30): int
    {
        return static::query()
            ->whereIn('status', ['confirmed', 'pending'])
            ->pastDue($slotDurationMinutes)
            ->update(['status' => 'completed']);
    }
}
