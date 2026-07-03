<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Appointments') }}
            </h2>
            <a href="{{ route('patient.calendar') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                Book New Appointment
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('patient.appointments') }}" class="mb-6">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by doctor, specialization, status, or notes..."
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Search
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('patient.appointments') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>

                    @if($appointments->count() > 0)
                        <div class="space-y-4">
                            @foreach($appointments as $apt)
                            <div class="border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="font-semibold text-lg">Dr. {{ $apt->doctor->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $apt->doctor->specialization }}</div>
                                    <div class="mt-2 text-sm">
                                        <span class="font-medium">{{ $apt->appointment_date->format('l, F j, Y') }}</span>
                                        <span class="text-gray-500">at</span>
                                        <span class="font-medium">{{ date('h:i A', strtotime($apt->appointment_time)) }}</span>
                                    </div>
                                    @if($apt->notes)
                                        <div class="mt-1 text-sm text-gray-600">{{ $apt->notes }}</div>
                                    @endif
                                    <div class="mt-2">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($apt->status === 'confirmed') bg-green-100 text-green-800
                                            @elseif($apt->status === 'cancelled') bg-red-100 text-red-800
                                            @elseif($apt->status === 'completed') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($apt->status) }}
                                        </span>
                                    </div>
                                </div>
                                @if($apt->status === 'confirmed' && $apt->appointment_date->format('Y-m-d') >= now()->format('Y-m-d'))
                                <div>
                                    <form action="{{ route('patient.cancel-appointment', $apt) }}" method="POST" class="inline cancel-appointment-form">
                                        @csrf
                                        <button type="submit" class="cancel-appointment-btn inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                            Cancel Appointment
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $appointments->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            @if(!empty($search))
                                <p>No appointments found matching "{{ $search }}".</p>
                            @else
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="mt-2">You have no appointments yet.</p>
                                <a href="{{ route('patient.calendar') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Book Your First Appointment
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.cancel-appointment-form').forEach((form) => {
                form.addEventListener('submit', function (e) {
                    const button = form.querySelector('.cancel-appointment-btn');

                    if (button.disabled) {
                        e.preventDefault();
                        return;
                    }

                    if (!confirm('Are you sure you want to cancel this appointment?')) {
                        e.preventDefault();
                        return;
                    }

                    button.disabled = true;
                    button.textContent = 'Cancelling...';
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                });
            });
        });
    </script>
</x-app-layout>
