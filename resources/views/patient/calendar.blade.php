<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Appointment Calendar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Calendar --}}
                <div class="lg:col-span-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <button type="button" onclick="changeMonth(-1)" class="text-blue-600 hover:text-blue-800 font-bold text-xl">&larr;</button>
                        <h3 class="text-lg font-semibold" id="month-year"></h3>
                        <button type="button" onclick="changeMonth(1)" class="text-blue-600 hover:text-blue-800 font-bold text-xl">&rarr;</button>
                    </div>
                    <div class="grid grid-cols-7 gap-1 text-center text-sm font-medium text-gray-500 mb-2">
                        <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                    </div>
                    <div id="calendar-days" class="grid grid-cols-7 gap-1"></div>
                </div>

                {{-- Selected Date & Available Doctors --}}
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div id="date-prompt" class="text-gray-500 text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="mt-2">Click on a date in the calendar to see available doctors and book an appointment.</p>
                    </div>
                    <div id="doctors-container" class="hidden">
                        <h3 class="text-lg font-semibold mb-2">Available on <span id="selected-date-display"></span></h3>
                        <div id="doctors-list" class="space-y-4 max-h-[500px] overflow-y-auto"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Booking Modal --}}
    <div id="booking-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6 relative">
            <button type="button" onclick="closeBookingModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">&times;</button>
            <h3 class="text-lg font-semibold mb-4">Book Appointment</h3>
            <form id="booking-form" method="POST" action="{{ route('patient.book-appointment') }}">
                @csrf
                <input type="hidden" name="doctor_id" id="modal-doctor-id">
                <input type="hidden" name="appointment_date" id="modal-appointment-date">
                <input type="hidden" name="appointment_time" id="modal-appointment-time">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Doctor</label>
                    <p id="modal-doctor-name" class="font-medium"></p>
                    <p id="modal-doctor-spec" class="text-sm text-gray-500"></p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date & Time</label>
                    <p id="modal-datetime" class="font-medium"></p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                    <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Any notes for the doctor..."></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" id="confirm-booking-btn" class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        Confirm Booking
                    </button>
                    <button type="button" onclick="closeBookingModal()" class="px-4 py-2 bg-gray-200 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const availableDoctorsUrl = '{{ route("patient.available-doctors") }}';

        let currentDate = new Date();
        let selectedDate = null;

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            document.getElementById('month-year').textContent = new Date(year, month).toLocaleString('default', { month: 'long', year: 'numeric' });

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();

            let html = '';
            for (let i = 0; i < firstDay; i++) {
                const d = daysInPrevMonth - firstDay + i + 1;
                html += `<div class="p-2 text-gray-300 text-sm">${d}</div>`;
            }
            const today = new Date();
            for (let d = 1; d <= daysInMonth; d++) {
                const date = new Date(year, month, d);
                const isPast = date < new Date(today.getFullYear(), today.getMonth(), today.getDate());
                const isToday = date.getTime() === new Date(today.getFullYear(), today.getMonth(), today.getDate()).getTime();
                const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                const cls = isPast ? 'text-gray-300 cursor-not-allowed' : 'text-gray-700 hover:bg-blue-100 cursor-pointer';
                const todayCls = isToday ? 'bg-blue-500 text-white hover:bg-blue-600 rounded' : '';
                const selectedCls = selectedDate === dateStr ? 'ring-2 ring-blue-500 ring-inset rounded' : '';
                html += `<div data-date="${dateStr}" class="p-2 text-center text-sm ${cls} ${todayCls} ${selectedCls} ${!isPast ? 'day-cell' : ''}" ${!isPast ? `onclick="selectDate('${dateStr}')"` : ''}>${d}</div>`;
            }
            document.getElementById('calendar-days').innerHTML = html;
        }

        function changeMonth(delta) {
            currentDate.setMonth(currentDate.getMonth() + delta);
            renderCalendar();
        }

        async function selectDate(dateStr) {
            selectedDate = dateStr;
            renderCalendar();

            document.getElementById('date-prompt').classList.add('hidden');
            document.getElementById('doctors-container').classList.remove('hidden');
            document.getElementById('selected-date-display').textContent = new Date(dateStr + 'T12:00:00').toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });

            try {
                const response = await fetch(`${availableDoctorsUrl}?date=${dateStr}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const doctors = await response.json();

                let html = '';
                if (doctors.length === 0) {
                    html = '<p class="text-gray-500">No doctors available on this date.</p>';
                } else {
                    doctors.forEach(doctor => {
                        html += `
                            <div class="border rounded-lg p-4">
                                <div class="font-semibold">Dr. ${doctor.name}</div>
                                <div class="text-sm text-gray-500">${doctor.specialization}</div>
                                ${doctor.bio ? `<div class="text-sm mt-1">${doctor.bio}</div>` : ''}
                                <div class="mt-3 flex flex-wrap gap-2">
                                    ${doctor.available_slots.map(slot => {
                                        const displayTime = slot.split(':').slice(0,2).join(':');
                                        const hour = parseInt(slot.split(':')[0]);
                                        const ampm = hour >= 12 ? 'PM' : 'AM';
                                        const hour12 = hour % 12 || 12;
                                        const min = slot.split(':')[1];
                                        const timeDisplay = `${hour12}:${min} ${ampm}`;
                                        return `<button type="button" onclick='openBookingModal(${JSON.stringify(doctor)}, "${dateStr}", "${slot}")' class="px-3 py-1 bg-blue-100 text-blue-800 rounded hover:bg-blue-200 text-sm">${timeDisplay}</button>`;
                                    }).join('')}
                                </div>
                            </div>
                        `;
                    });
                }
                document.getElementById('doctors-list').innerHTML = html;
            } catch (e) {
                document.getElementById('doctors-list').innerHTML = '<p class="text-red-500">Error loading available doctors.</p>';
            }
        }

        function resetConfirmBookingButton() {
            const confirmBtn = document.getElementById('confirm-booking-btn');
            confirmBtn.disabled = false;
            confirmBtn.textContent = confirmBtn.dataset.originalText || 'Confirm Booking';
            confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        function openBookingModal(doctor, dateStr, timeStr) {
            resetConfirmBookingButton();

            const hour = parseInt(timeStr.split(':')[0]);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const hour12 = hour % 12 || 12;
            const min = timeStr.split(':')[1];
            const timeDisplay = `${hour12}:${min} ${ampm}`;
            const dateDisplay = new Date(dateStr + 'T12:00:00').toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });

            document.getElementById('modal-doctor-id').value = doctor.id;
            document.getElementById('modal-appointment-date').value = dateStr;
            document.getElementById('modal-appointment-time').value = timeStr;
            document.getElementById('modal-doctor-name').textContent = 'Dr. ' + doctor.name;
            document.getElementById('modal-doctor-spec').textContent = doctor.specialization;
            document.getElementById('modal-datetime').textContent = dateDisplay + ' at ' + timeDisplay;

            document.getElementById('booking-modal').classList.remove('hidden');
            document.getElementById('booking-modal').classList.add('flex');
        }

        function closeBookingModal() {
            document.getElementById('booking-modal').classList.add('hidden');
            document.getElementById('booking-modal').classList.remove('flex');
            resetConfirmBookingButton();
        }

        function lockSubmitButton(button, loadingText) {
            button.disabled = true;
            button.dataset.originalText = button.textContent;
            button.textContent = loadingText;
            button.classList.add('opacity-50', 'cursor-not-allowed');
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderCalendar();

            const bookingForm = document.getElementById('booking-form');
            const confirmBtn = document.getElementById('confirm-booking-btn');

            bookingForm.addEventListener('submit', function (e) {
                if (confirmBtn.disabled) {
                    e.preventDefault();
                    return;
                }
                lockSubmitButton(confirmBtn, 'Booking...');
            });
        });
    </script>
</x-app-layout>
