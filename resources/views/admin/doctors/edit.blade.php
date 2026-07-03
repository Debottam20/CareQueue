<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Doctor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Doctor Details --}}
                    <div class="space-y-4 mb-8">
                        <h3 class="text-lg font-medium">Doctor Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name *</label>
                                <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" name="email" value="{{ old('email', $doctor->email) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Specialization *</label>
                                <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('specialization')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone</label>
                                <x-phone-input name="phone" :value="$doctor->phone"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                <p class="mt-1 text-xs text-gray-500">10-digit number only (no letters or symbols).</p>
                                @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Bio</label>
                                <textarea name="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('bio', $doctor->bio) }}</textarea>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Active</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Time Slots --}}
                    <div class="space-y-4 mb-8">
                        <h3 class="text-lg font-medium">Available Time Slots (Recurring Weekly)</h3>
                        <div id="time-slots-container">
                            @forelse($doctor->timeSlots as $index => $slot)
                            <div class="time-slot-row flex gap-4 items-end mb-3 p-3 bg-gray-50 rounded">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700">Day</label>
                                    <select name="time_slots[{{ $index }}][day_of_week]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                        <option value="{{ $day }}" {{ $slot->day_of_week == $day ? 'selected' : '' }}>{{ $day }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Start</label>
                                    <input type="time" name="time_slots[{{ $index }}][start_time]" value="{{ substr($slot->start_time, 0, 5) }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">End</label>
                                    <input type="time" name="time_slots[{{ $index }}][end_time]" value="{{ substr($slot->end_time, 0, 5) }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Duration</label>
                                    <input type="number" name="time_slots[{{ $index }}][slot_duration]" value="{{ $slot->slot_duration }}" min="15" max="120" step="15"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <button type="button" onclick="removeSlot(this)" class="text-red-600 hover:text-red-800 p-2">Remove</button>
                            </div>
                            @empty
                            <div class="time-slot-row flex gap-4 items-end mb-3 p-3 bg-gray-50 rounded">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700">Day</label>
                                    <select name="time_slots[0][day_of_week]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                        <option value="Sunday">Sunday</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Start</label>
                                    <input type="time" name="time_slots[0][start_time]" value="09:00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">End</label>
                                    <input type="time" name="time_slots[0][end_time]" value="17:00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Duration</label>
                                    <input type="number" name="time_slots[0][slot_duration]" value="30" min="15" max="120" step="15" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <button type="button" onclick="removeSlot(this)" class="text-red-600 hover:text-red-800 p-2">Remove</button>
                            </div>
                            @endforelse
                        </div>
                        <button type="button" onclick="addSlot()" class="inline-flex items-center px-3 py-1 bg-gray-200 rounded-md text-sm hover:bg-gray-300">
                            + Add Time Slot
                        </button>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            Update Doctor
                        </button>
                        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let slotIndex = {{ $doctor->timeSlots->count() > 0 ? $doctor->timeSlots->count() : 1 }};
        function addSlot() {
            const container = document.getElementById('time-slots-container');
            const html = `
                <div class="time-slot-row flex gap-4 items-end mb-3 p-3 bg-gray-50 rounded">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Day</label>
                        <select name="time_slots[${slotIndex}][day_of_week]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start</label>
                        <input type="time" name="time_slots[${slotIndex}][start_time]" value="09:00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End</label>
                        <input type="time" name="time_slots[${slotIndex}][end_time]" value="17:00" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration</label>
                        <input type="number" name="time_slots[${slotIndex}][slot_duration]" value="30" min="15" max="120" step="15" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <button type="button" onclick="removeSlot(this)" class="text-red-600 hover:text-red-800 p-2">Remove</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            slotIndex++;
        }
        function removeSlot(btn) {
            const rows = document.querySelectorAll('.time-slot-row');
            if (rows.length > 1) btn.closest('.time-slot-row').remove();
        }
    </script>
</x-app-layout>
