<x-app-layout>
    @php
        $isAdmin = auth()->user()->isAdmin();
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Patient Details</h1>
                <p class="mt-1 text-sm text-slate-600">Full patient profile with appointment history, doctor, and service
                    details.</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('patients.index') }}">
                    <x-secondary-button type="button">Back to Patients</x-secondary-button>
                </a>

                @if ($isAdmin)
                    <a href="{{ route('patients.edit', $patient) }}">
                        <x-primary-button type="button">Edit Patient</x-primary-button>
                    </a>
                @endif
            </div>
        </div>

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="xl:col-span-1 space-y-8">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Patient Profile</h2>
                    <div class="mt-5 space-y-4 text-sm text-slate-700">
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">First Name
                                </div>
                                <div class="mt-1 font-medium text-slate-900">{{ $patient->first_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Middle Name
                                </div>
                                <div class="mt-1 font-medium text-slate-900">{{ $patient->middle_name ?: 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Last Name
                                </div>
                                <div class="mt-1 font-medium text-slate-900">{{ $patient->last_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Gender</div>
                                <div class="mt-1 font-medium text-slate-900">{{ $patient->gender }}</div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Birthdate
                                </div>
                                <div class="mt-1 font-medium text-slate-900">
                                    {{ $patient->birthdate?->format('M d, Y') }}</div>
                            </div>
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Phone Number
                                </div>
                                <div class="mt-1 font-medium text-slate-900">{{ $patient->phone_number }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="xl:col-span-2">
                <div class="border border-slate-200 bg-white shadow-sm">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                        <div>
                            <h2 class="text-lg font-semibold">Appointment History</h2>
                            <p class="text-xs text-slate-200">Appointments loaded with doctor and service details.</p>
                        </div>
                        <div
                            class="rounded border border-slate-500 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-100">
                            {{ $patient->appointments->count() }} total
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Date</th>
                                    <th class="px-4 py-3 font-semibold">Time</th>
                                    <th class="px-4 py-3 font-semibold">Doctor</th>
                                    <th class="px-4 py-3 font-semibold">Service</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                @forelse ($patient->appointments as $appointment)
                                    <tr class="odd:bg-white even:bg-slate-50/70 hover:bg-blue-50/40">
                                        <td class="px-4 py-3">{{ $appointment->appointment_date?->format('M d, Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $appointment->appointment_start_time instanceof \Illuminate\Support\Carbon ? $appointment->appointment_start_time->format('H:i') : \Illuminate\Support\Str::of((string) $appointment->appointment_start_time)->substr(0, 5) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($appointment->doctor)
                                                <div class="font-medium text-slate-900">
                                                    {{ $appointment->doctor->first_name }}
                                                    {{ $appointment->doctor->last_name }}
                                                </div>
                                                <div class="text-xs text-slate-500">
                                                    {{ $appointment->doctor->specialty }}</div>
                                            @else
                                                <span class="text-slate-500">Not assigned</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($appointment->service)
                                                <div class="font-medium text-slate-900">
                                                    {{ $appointment->service->service_name }}</div>
                                                <div class="text-xs text-slate-500">
                                                    PHP {{ number_format($appointment->service->price, 2) }} •
                                                    {{ $appointment->service->duration_minutes }} min
                                                </div>
                                            @else
                                                <span class="text-slate-500">No service</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="inline-flex items-center border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium uppercase tracking-wide text-slate-700">
                                                {{ $appointment->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                            No appointments found for this patient.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
