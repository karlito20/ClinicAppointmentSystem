<x-app-layout>
    @php
        $appointmentDateValue = $appointment->appointment_date?->format('Y-m-d');
        $appointmentTimeValue =
            $appointment->appointment_start_time instanceof \Illuminate\Support\Carbon
                ? $appointment->appointment_start_time->format('H:i')
                : \Illuminate\Support\Str::of((string) $appointment->appointment_start_time)->substr(0, 5);
        $patient = $appointment->patient;
        $doctor = $appointment->doctor;
        $service = $appointment->service;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Edit Appointment</h1>
                    <p class="mt-1 text-sm text-slate-600">Review all related records and update the appointment details.
                    </p>
                </div>

                <a href="{{ route('appointments.index') }}">
                    <x-secondary-button type="button">Back to Appointments</x-secondary-button>
                </a>
            </div>
        </div>

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="xl:col-span-2 space-y-8">

                <div class="grid gap-8 lg:grid-cols-2">
                    <div class="border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">Patient Details</h2>
                        <div class="mt-5 space-y-4 text-sm text-slate-700">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">First
                                        Name</div>
                                    <div class="mt-1 font-medium text-slate-900">
                                        {{ $patient->first_name }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Middle
                                        Name</div>
                                    <div class="mt-1 font-medium text-slate-900">
                                        {{ $patient->middle_name ?: 'N/A' }}</div>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Last
                                        Name</div>
                                    <div class="mt-1 font-medium text-slate-900">{{ $patient->last_name }}
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Gender
                                    </div>
                                    <div class="mt-1 font-medium text-slate-900">{{ $patient->gender }}
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">
                                        Birthdate</div>
                                    <div class="mt-1 font-medium text-slate-900">
                                        {{ $patient->birthdate?->format('M d, Y') }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Phone
                                        Number</div>
                                    <div class="mt-1 font-medium text-slate-900">
                                        {{ $patient->phone_number }}</div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">Service Details</h2>
                        <div class="mt-5 grid gap-4 md:grid-cols-2">
                            <div class="border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Service Name
                                </div>
                                <div class="mt-1 font-medium text-slate-900">{{ $service->service_name }}
                                </div>
                            </div>
                            <div class="border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Price</div>
                                <div class="mt-1 font-medium text-slate-900">
                                    PHP {{ number_format($service->price, 2) }}</div>
                            </div>
                            <div class="border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Description
                                </div>
                                <div class="mt-1 text-sm leading-6 text-slate-700">{{ $service->description }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">Doctor Details</h2>
                        @if ($doctor)
                            <div class="mt-5 space-y-4 text-sm text-slate-700">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">
                                            First
                                            Name</div>
                                        <div class="mt-1 font-medium text-slate-900">{{ $doctor->first_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Last
                                            Name</div>
                                        <div class="mt-1 font-medium text-slate-900">{{ $doctor->last_name }}
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">
                                        Specialty
                                    </div>
                                    <div class="mt-1 font-medium text-slate-900">{{ $doctor->specialty }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">License
                                        Number</div>
                                    <div class="mt-1 font-medium text-slate-900">{{ $doctor->license_number }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div
                                class="mt-5 border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-600">
                                No doctor has been assigned to this appointment yet.
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <aside class="xl:col-span-1 space-y-8">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-lg font-semibold text-slate-900">Update Appointment</h2>
                        <p class="mt-1 text-sm text-slate-600">Only the appointment schedule and status can be changed
                            here.</p>
                    </div>

                    <form action="{{ route('appointments.update', $appointment) }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-2">
                            <x-input-label for="appointment_date" :value="__('Appointment Date')" />
                            <x-text-input id="appointment_date" class="block w-full" type="date"
                                name="appointment_date" value="{{ $appointmentDateValue }}" required
                                :disabled="!auth()->user()->isAdmin()" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="appointment_start_time" :value="__('Appointment Time')" />
                            <x-text-input id="appointment_start_time" class="block w-full" type="time"
                                name="appointment_start_time" value="{{ $appointmentTimeValue }}" required
                                :disabled="!auth()->user()->isAdmin()" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                                <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="scheduled" {{ $appointment->status === 'scheduled' ? 'selected' : '' }}>
                                    Scheduled</option>
                                <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>
                                    Completed</option>
                                <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled</option>
                            </select>
                        </div>

                        @if (!$doctor)
                            <div class="space-y-2">
                                <x-input-label for="doctor_id" :value="__('Assign Doctor')" />
                                <select id="doctor_id" name="doctor_id"
                                    class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                                    <option value="">Select a doctor</option>
                                    @foreach ($doctors as $availableDoctor)
                                        <option value="{{ $availableDoctor->id }}">
                                            {{ $availableDoctor->first_name }} {{ $availableDoctor->last_name }}
                                            | {{ $availableDoctor->specialty }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                                <div class="font-semibold text-slate-900">Assigned Doctor</div>
                                <div class="mt-2 space-y-1">
                                    <div>{{ $doctor->first_name }} {{ $doctor->last_name }}</div>
                                    <div>{{ $doctor->specialty }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                            <div class="font-semibold text-slate-900">Current Snapshot</div>
                            <div class="mt-2 space-y-1">
                                <div><span class="font-medium text-slate-800">Date:</span>
                                    {{ $appointmentDateValue ?? 'N/A' }}</div>
                                <div><span class="font-medium text-slate-800">Time:</span>
                                    {{ $appointmentTimeValue ?? 'N/A' }}</div>
                                <div><span class="font-medium text-slate-800">Status:</span>
                                    {{ $appointment->status }}</div>
                                <div><span class="font-medium text-slate-800">Doctor:</span>
                                    {{ $doctor ? $doctor->first_name . ' ' . $doctor->last_name : 'Not assigned yet' }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <a href="{{ route('appointments.index') }}">
                                <x-secondary-button type="button">Cancel</x-secondary-button>
                            </a>
                            <x-primary-button type="submit">Update Appointment</x-primary-button>
                        </div>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
