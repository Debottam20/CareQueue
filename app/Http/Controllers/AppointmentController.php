<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use App\Notifications\AppointmentConfirmationNotification;
use App\Notifications\DoctorAppointmentNotification;
use App\Notifications\DoctorAppointmentCancelledNotification;
use App\Notifications\PatientAppointmentCancelledNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Show calendar view
     */
    public function calendar()
    {
        return view('patient.calendar');
    }

    /**
     * Get available doctors for a specific date (AJAX)
     */
    public function getAvailableDoctors(Request $request)
    {
        $date = $request->input('date');

        if (!$date) {
            return response()->json(['error' => 'Date is required'], 400);
        }

        $doctors = Doctor::where('is_active', true)->get();

        $availableDoctors = [];

        foreach ($doctors as $doctor) {
            $slots = $doctor->getAvailableSlotsForDate($date);

            if (count($slots) > 0) {
                $availableDoctors[] = [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'specialization' => $doctor->specialization,
                    'email' => $doctor->email,
                    'phone' => $doctor->phone,
                    'bio' => $doctor->bio,
                    'available_slots' => $slots,
                ];
            }
        }

        return response()->json($availableDoctors);
    }

    /**
     * Book an appointment
     */
    public function book(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'notes' => 'nullable|string',
        ]);

        $appointmentDateTime = Carbon::parse(
            $validated['appointment_date'] . ' ' . $validated['appointment_time']
        );

        if ($appointmentDateTime->lte(now())) {
            return back()->with('error', 'This time slot has already passed. Please choose a future time.');
        }

        // Check if slot is already taken by a non-cancelled appointment
        $exists = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->with('error', 'This time slot is no longer available!');
        }

        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'doctor_id' => $validated['doctor_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'confirmed',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Load relationships for notifications
        $appointment->load(['user', 'doctor']);

        // Send confirmation notification to patient
        try {
            $appointment->user->notify(new AppointmentConfirmationNotification($appointment));
        } catch (\Exception $e) {
            \Log::error('Failed to send patient notification: ' . $e->getMessage());
        }

        // Send notification to doctor
        try {
            $appointment->doctor->notify(new DoctorAppointmentNotification($appointment));
        } catch (\Exception $e) {
            \Log::error('Failed to send doctor notification: ' . $e->getMessage());
        }

        return redirect()->route('patient.appointments')
            ->with('success', 'Appointment booked successfully! Confirmation email has been sent.');
    }

    /**
     * Show patient's appointments
     */
    public function myAppointments(Request $request)
    {
        $search = $request->input('search');

        $appointments = Appointment::with('doctor')
            ->where('user_id', auth()->id())
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('status', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('doctor', function ($doctorQuery) use ($search) {
                            $doctorQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('specialization', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByRaw("CASE WHEN status = 'confirmed' THEN 0 WHEN status = 'pending' THEN 1 WHEN status = 'completed' THEN 2 ELSE 3 END")
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('patient.appointments', compact('appointments', 'search'));
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Appointment $appointment)
    {
        // Make sure the user owns this appointment
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        $appointment->load(['user', 'doctor']);
        $appointment->update(['status' => 'cancelled']);

        // Notify patient about the cancellation
        try {
            $appointment->user->notify(new PatientAppointmentCancelledNotification($appointment));
        } catch (\Exception $e) {
            \Log::error('Failed to send patient cancellation notification: '.$e->getMessage());
        }

        // Notify doctor about the cancellation
        try {
            $appointment->doctor->notify(new DoctorAppointmentCancelledNotification($appointment));
        } catch (\Exception $e) {
            \Log::error('Failed to send doctor cancellation notification: '.$e->getMessage());
        }

        return back()->with('success', 'Appointment cancelled successfully! A confirmation email has been sent.');
    }
}
