<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalDoctors = Doctor::count();
        $activeDoctors = Doctor::where('is_active', true)->count();
        $totalPatients = Patient::count();
        $totalAppointments = Appointment::where('status', 'confirmed')->count();
        $todayAppointments = Appointment::where('status', 'confirmed')
            ->whereDate('appointment_date', today())
            ->count();
        $todaysAppointments = Appointment::with(['user', 'doctor'])
            ->where('status', 'confirmed')
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'activeDoctors',
            'totalPatients',
            'totalAppointments',
            'todayAppointments',
            'todaysAppointments'
        ));
    }

    /**
     * Show all appointments
     */
    public function appointments(Request $request)
    {
        $search = $request->input('search');

        $appointments = Appointment::with(['user', 'doctor'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('status', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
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
            ->paginate(20)
            ->withQueryString();

        return view('admin.appointments.index', compact('appointments', 'search'));
    }
}
