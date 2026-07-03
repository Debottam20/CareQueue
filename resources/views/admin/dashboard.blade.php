<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Stats --}}
            <div class="flex flex-row flex-nowrap gap-4 mb-8 overflow-x-auto">
                <div class="flex-1 min-w-0 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Doctors</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalDoctors }}</div>
                </div>
                <div class="flex-1 min-w-0 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Active Doctors</div>
                    <div class="text-2xl font-bold text-green-600">{{ $activeDoctors }}</div>
                </div>
                <div class="flex-1 min-w-0 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Patients</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalPatients }}</div>
                </div>
                <div class="flex-1 min-w-0 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total Appointments</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalAppointments }}</div>
                </div>
                <div class="flex-1 min-w-0 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Today's Appointments</div>
                    <div class="text-2xl font-bold text-blue-600">{{ $todayAppointments }}</div>
                </div>
            </div>

            {{-- Today's Appointments --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Today's Appointments</h3>
                    @if($todaysAppointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($todaysAppointments as $apt)
                                    <tr>
                                        <td class="px-4 py-3 text-sm">{{ $apt->user->name }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $apt->doctor->name }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $apt->appointment_date->format('M d, Y') }}</td>
                                        <td class="px-4 py-3 text-sm">{{ date('h:i A', strtotime($apt->appointment_time)) }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($apt->status === 'confirmed') bg-green-100 text-green-800
                                                @elseif($apt->status === 'cancelled') bg-red-100 text-red-800
                                                @elseif($apt->status === 'completed') bg-blue-100 text-blue-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ ucfirst($apt->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.appointments') }}" class="text-blue-600 hover:text-blue-800 text-sm">View all appointments →</a>
                        </div>
                    @else
                        <p class="text-gray-500">No confirmed appointments scheduled for today.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
