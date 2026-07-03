<?php

namespace App\Models;

use App\Models\Concerns\ReusesDeletedIds;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Doctor extends Model
{
    use HasFactory, Notifiable, ReusesDeletedIds;

    protected $fillable = [
        'name',
        'email',
        'specialization',
        'phone',
        'bio',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get time slots for this doctor
     */
    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class);
    }

    /**
     * Get appointments for this doctor
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableSlotsForDate($date)
    {
        $dayOfWeek = date('l', strtotime($date));

        $timeSlots = $this->timeSlots()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->get();

        $availableSlots = [];

        foreach ($timeSlots as $timeSlot) {
            $slots = $this->generateSlots($timeSlot->start_time, $timeSlot->end_time, $timeSlot->slot_duration);

            foreach ($slots as $slot) {
                // For today, skip time slots that have already passed
                if ($date === date('Y-m-d') && $slot <= date('H:i:s')) {
                    continue;
                }

                // Check if this slot is already booked (exclude cancelled - those free the slot)
                $isBooked = $this->appointments()
                    ->where('appointment_date', $date)
                    ->where('appointment_time', $slot)
                    ->where('status', '!=', 'cancelled')
                    ->exists();

                if (!$isBooked) {
                    $availableSlots[] = $slot;
                }
            }
        }

        return $availableSlots;
    }

    /**
     * Generate individual time slots
     */
    private function generateSlots($startTime, $endTime, $duration)
    {
        $slots = [];
        $start = strtotime($startTime);
        $end = strtotime($endTime);

        while ($start < $end) {
            $slots[] = date('H:i:s', $start);
            $start = strtotime("+{$duration} minutes", $start);
        }

        return $slots;
    }
}
