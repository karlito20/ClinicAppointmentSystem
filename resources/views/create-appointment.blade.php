<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Slate&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        @include('layouts.guest-navbar')
    </header>
    <div class="lg:mx-48 md:mx-32 mx-12 my-12">
        <div class="text-2xl md:text-4xl font-bold text-slate-900 break-words">Create Appointment</div>
        <div class="my-6">
            <form id="appointment-form" action="{{ route('home.store') }}" method="post">
                @csrf
                <div id="section-1">
                    <div class="text-xs font-medium text-slate-600 mb-2">Step 1 of 4</div>
                    <div class="w-full border rounded-full h-4 bg-white">
                        <div class="w-1/6 h-full bg-blue-600 rounded-full"></div>
                    </div>
                    <div class="w-full border my-2 bg-white p-6 rounded">
                        {{-- STEP 1 --}}
                        <div class="text-2xl font-bold text-slate-900 mb-6">Select Service</div>

                        <div class="space-y-3">
                            @forelse($services as $service)
                                <label
                                    class="flex items-start gap-4 cursor-pointer border border-slate-200 p-4 hover:bg-slate-50 transition duration-150 ease-in-out">
                                    <input type="radio" name="service_id" value="{{ $service->id }}"
                                        class="mt-1 h-5 w-5 text-blue-600" required>
                                    <div class="flex-1 min-w-0">
                                        <div class="font-semibold text-slate-900">{{ $service->service_name }}</div>
                                        <p class="text-sm text-slate-600 mt-1">{{ $service->description }}</p>
                                        <div class="flex gap-4 mt-3 text-sm text-slate-700">
                                            <span><strong>Price:</strong>
                                                PHP {{ number_format($service->price, 2) }}</span>
                                            <span><strong>Duration:</strong> {{ $service->duration_minutes }} min</span>
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <p class="text-slate-500">No services available</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div id="section-2" class="hidden">
                    <div class="text-xs font-medium text-slate-600 mb-2">Step 2 of 4</div>
                    <div class="w-full border rounded-full h-4 bg-white">
                        <div class="w-2/4 h-full bg-blue-600 rounded-full"></div>
                    </div>
                    <div class="w-full border my-2 bg-white p-6 rounded">
                        {{-- STEP 2 --}}
                        <div class="text-2xl font-bold text-slate-900 mb-6">Schedule your Appointment</div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Date Picker -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-900 mb-2">Select Date</label>
                                <input type="date" name="appointment_date"
                                    class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900" required>
                            </div>

                            <!-- Time Slots -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-900 mb-2">Select Time</label>
                                <div class="space-y-2 max-h-64 overflow-y-auto">
                                    @php
                                        $timeSlots = [
                                            '08:00' => '8:00 AM',
                                            '09:00' => '9:00 AM',
                                            '10:00' => '10:00 AM',
                                            '11:00' => '11:00 AM',
                                            '13:00' => '1:00 PM',
                                            '14:00' => '2:00 PM',
                                            '15:00' => '3:00 PM',
                                            '16:00' => '4:00 PM',
                                            '17:00' => '5:00 PM',
                                        ];
                                    @endphp
                                    @foreach ($timeSlots as $value => $label)
                                        <label
                                            class="flex items-center gap-3 p-2 border border-slate-200 rounded cursor-pointer hover:bg-slate-50 transition duration-150">
                                            <input type="radio" name="appointment_start_time"
                                                value="{{ $value }}" class="h-4 w-4 text-blue-600" required>
                                            <span class="text-sm text-slate-700">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="section-3" class="hidden">
                    <div class="text-xs font-medium text-slate-600 mb-2">Step 3 of 4</div>
                    <div class="w-full border rounded-full h-4 bg-white">
                        <div class="w-3/4 h-full bg-blue-600 rounded-full"></div>
                    </div>
                    <div class="w-full border my-2 bg-white p-6 rounded">
                        {{-- STEP 3 --}}
                        <div class="text-2xl font-bold text-slate-900 mb-6">Personal Details</div>

                        <div class="space-y-4">
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-900 mb-2">First Name</label>
                                    <input type="text" name="first_name"
                                        class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                        placeholder="John" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-900 mb-2">Middle Name</label>
                                    <input type="text" name="middle_name"
                                        class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                        placeholder="Optional">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-900 mb-2">Last Name</label>
                                <input type="text" name="last_name"
                                    class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                    placeholder="Doe" required>
                            </div>


                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-900 mb-2">Gender</label>
                                    <select name="gender"
                                        class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                        required>
                                        <option value="">Select Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>
                                        <option value="O">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-900 mb-2">Date of Birth</label>
                                    <input type="date" name="birthdate"
                                        class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                        required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-900 mb-2">Phone Number</label>
                                <input type="tel" name="phone_number"
                                    class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900"
                                    placeholder="09XXXXXXXXX" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="section-4" class="hidden">
                    <div class="text-xs font-medium text-slate-600 mb-2">Step 4 of 4</div>
                    <div class="w-full border rounded-full h-4 bg-white">
                        <div class="w-4/4 h-full bg-blue-600 rounded-full"></div>
                    </div>
                    <div class="w-full border my-2 bg-white p-6 rounded">
                        {{-- STEP 4 --}}
                        <div class="text-2xl font-bold text-slate-900 mb-6">Review Details</div>

                        <div class="space-y-6">
                            <!-- Service Review -->
                            <div class="border border-slate-200 rounded p-4 bg-slate-50">
                                <div class="text-base font-semibold text-slate-900 mb-3">Selected Service</div>
                                <div class="space-y-2 text-sm text-slate-700">
                                    <p><strong>Service:</strong> <span id="review-service">-</span></p>
                                    <p><strong>Price:</strong> <span id="review-price">-</span></p>
                                    <p><strong>Duration:</strong> <span id="review-duration">-</span></p>
                                </div>
                            </div>

                            <!-- Schedule Review -->
                            <div class="border border-slate-200 rounded p-4 bg-slate-50">
                                <div class="text-base font-semibold text-slate-900 mb-3">Appointment Schedule</div>
                                <div class="space-y-2 text-sm text-slate-700">
                                    <p><strong>Date:</strong> <span id="review-date">-</span></p>
                                    <p><strong>Time:</strong> <span id="review-time">-</span></p>
                                </div>
                            </div>

                            <!-- Personal Details Review -->
                            <div class="border border-slate-200 rounded p-4 bg-slate-50">
                                <div class="text-base font-semibold text-slate-900 mb-3">Personal Information</div>
                                <div class="space-y-2 text-sm text-slate-700">
                                    <p><strong>Name:</strong> <span id="review-name">-</span></p>
                                    <p><strong>Gender:</strong> <span id="review-gender">-</span></p>
                                    <p><strong>Date of Birth:</strong> <span id="review-birthdate">-</span></p>
                                    <p><strong>Phone Number:</strong> <span id="review-phone">-</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row sm:items-center gap-3">
                            <button type="submit" id="submit-button"
                                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition duration-150"
                                disabled>
                                Submit Appointment
                            </button>
                            <p id="submit-help-message" class="text-sm text-red-600">
                                Please complete all required fields in previous steps to continue.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between my-4">
                    <a href="{{ route('home') }}"><button type="button" id="cancel-button">Cancel</button></a>
                    <div class="flex gap-4">
                        <button type="button" id="prev-button">Previous</button>
                        <button type="button" id="next-button">Next</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        const sections = document.querySelectorAll('[id^="section-"]');
        const form = document.getElementById('appointment-form');
        const submitButton = document.getElementById('submit-button');
        let currentSection = 0;

        function isFormComplete() {
            const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');

            for (const field of requiredFields) {
                if (field.type === 'radio') {
                    const checkedRadio = form.querySelector(`input[name="${field.name}"]:checked`);
                    if (!checkedRadio) {
                        return false;
                    }
                    continue;
                }

                if (!field.value.trim()) {
                    return false;
                }
            }

            return true;
        }

        function updateSubmitButtonState() {
            const formComplete = isFormComplete();
            submitButton.disabled = !formComplete;

            const submitHelpMessage = document.getElementById('submit-help-message');
            if (submitHelpMessage) {
                submitHelpMessage.classList.toggle('hidden', formComplete);
            }
        }

        function updateReview() {
            // Get selected service
            const selectedService = document.querySelector('input[name="service_id"]:checked');
            if (selectedService) {
                const serviceOption = selectedService.closest('label');
                const serviceName = serviceOption.querySelector('.font-semibold').textContent.trim();
                const priceText = serviceOption.textContent;
                const durationText = serviceOption.textContent;

                // Extract price and duration from text
                const priceMatch = priceText.match(/PHP\s*([\d,]+\.\d{2})/);
                const durationMatch = durationText.match(/(\d+)\s*min/);

                document.getElementById('review-service').textContent = serviceName;
                document.getElementById('review-price').textContent = priceMatch ? `PHP ${priceMatch[1]}` : '-';
                document.getElementById('review-duration').textContent = durationMatch ? durationMatch[0] : '-';
            }

            // Get date and time
            const appointmentDate = document.querySelector('input[name="appointment_date"]').value;
            const selectedTime = document.querySelector('input[name="appointment_start_time"]:checked');
            if (appointmentDate) {
                const dateObj = new Date(appointmentDate + 'T00:00:00');
                const formattedDate = dateObj.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                document.getElementById('review-date').textContent = formattedDate;
            }
            if (selectedTime) {
                const timeLabel = selectedTime.closest('label').querySelector('span').textContent.trim();
                document.getElementById('review-time').textContent = timeLabel;
            }

            // Get personal details
            const firstName = document.querySelector('input[name="first_name"]').value.trim();
            const middleName = document.querySelector('input[name="middle_name"]').value.trim();
            const lastName = document.querySelector('input[name="last_name"]').value.trim();
            const gender = document.querySelector('select[name="gender"]').value;
            const birthdate = document.querySelector('input[name="birthdate"]').value;
            const phone = document.querySelector('input[name="phone_number"]').value.trim();

            const fullName = [firstName, middleName, lastName].filter(n => n).join(' ');
            document.getElementById('review-name').textContent = fullName || '-';

            const genderMap = {
                'M': 'Male',
                'F': 'Female',
                'O': 'Other'
            };
            document.getElementById('review-gender').textContent = genderMap[gender] || '-';

            if (birthdate) {
                const birthdateObj = new Date(birthdate + 'T00:00:00');
                const formattedBirthdate = birthdateObj.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                document.getElementById('review-birthdate').textContent = formattedBirthdate;
            }
            document.getElementById('review-phone').textContent = phone || '-';
        }

        form.addEventListener('input', updateSubmitButtonState);
        form.addEventListener('change', updateSubmitButtonState);

        document.getElementById('next-button').addEventListener('click', (e) => {
            if (currentSection < sections.length - 1) {
                sections[currentSection].classList.add('hidden');
                currentSection++;
                sections[currentSection].classList.remove('hidden');

                // Update review when reaching step 4
                if (currentSection === 3) {
                    updateReview();
                }

                updateSubmitButtonState();
            }
        });

        document.getElementById('prev-button').addEventListener('click', (e) => {
            if (currentSection > 0) {
                sections[currentSection].classList.add('hidden');
                currentSection--;
                sections[currentSection].classList.remove('hidden');
                updateSubmitButtonState();
            }
        });

        updateSubmitButtonState();
    </script>
</body>

</html>
