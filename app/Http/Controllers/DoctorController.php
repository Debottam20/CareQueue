<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\TimeSlot;
use App\Validation\PhoneRules;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of doctors
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $doctors = Doctor::withCount('timeSlots', 'appointments')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.doctors.index', compact('doctors', 'search'));
    }

    /**
     * Show the form for creating a new doctor
     */
    public function create()
    {
        return view('admin.doctors.create');
    }

    /**
     * Store a newly created doctor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email',
            'specialization' => 'required|string|max:255',
            'phone' => PhoneRules::optional(),
            'bio' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $doctor = Doctor::create($validated);

        // Handle time slots
        if ($request->has('time_slots')) {
            foreach ($request->time_slots as $slotData) {
                if (isset($slotData['day_of_week']) && isset($slotData['start_time']) && isset($slotData['end_time'])) {
                    TimeSlot::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $slotData['day_of_week'],
                        'start_time' => $slotData['start_time'],
                        'end_time' => $slotData['end_time'],
                        'slot_duration' => $slotData['slot_duration'] ?? 30,
                        'is_available' => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor added successfully!');
    }

    /**
     * Display the specified doctor (redirect to edit)
     */
    public function show(Doctor $doctor)
    {
        return redirect()->route('admin.doctors.edit', $doctor);
    }

    /**
     * Show the form for editing the specified doctor
     */
    public function edit(Doctor $doctor)
    {
        $doctor->load('timeSlots');
        return view('admin.doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified doctor
     */
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'specialization' => 'required|string|max:255',
            'phone' => PhoneRules::optional(),
            'bio' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', false);

        $doctor->update($validated);

        // Update time slots - delete old ones and create new ones
        $doctor->timeSlots()->delete();

        if ($request->has('time_slots')) {
            foreach ($request->time_slots as $slotData) {
                if (isset($slotData['day_of_week']) && isset($slotData['start_time']) && isset($slotData['end_time'])) {
                    TimeSlot::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $slotData['day_of_week'],
                        'start_time' => $slotData['start_time'],
                        'end_time' => $slotData['end_time'],
                        'slot_duration' => $slotData['slot_duration'] ?? 30,
                        'is_available' => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor updated successfully!');
    }

    /**
     * Remove the specified doctor
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor deleted successfully!');
    }
}
