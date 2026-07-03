<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Appointments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.appointments') }}" class="mb-6">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by patient, doctor, specialization, status, or notes..."
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Search
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('admin.appointments') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>

                    @if($appointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($appointments as $apt)
                                    <tr>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="font-medium">{{ $apt->user->name }}</div>
                                            <div class="text-gray-500">{{ $apt->user->email }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="font-medium">{{ $apt->doctor->name }}</div>
                                            <div class="text-gray-500">{{ $apt->doctor->specialization }}</div>
                                        </td>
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
                                        <td class="px-4 py-3 text-sm max-w-xs truncate">{{ $apt->notes ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $appointments->links() }}
                        </div>
                    @else
                        <p class="text-gray-500">
                            @if(!empty($search))
                                No appointments found matching "{{ $search }}".
                            @else
                                No appointments found.
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
