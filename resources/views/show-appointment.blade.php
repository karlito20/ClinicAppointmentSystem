<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    @include('layouts.guest-navbar')
    <main>
        <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
            <!-- Header -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Appointment Details</h1>
                        <p class="mt-1 text-sm text-slate-600">Appointment #{{ $appointment->id }}</p>
                    </div>
                    <a href="{{ route('home') }}"
                        class="rounded bg-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">
                        ← Back
                    </a>
                </div>
            </div>

            <!-- Appointment Status Card -->
            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Status</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div
                            class="inline-block rounded-full px-4 py-2 text-sm font-semibold
                        @if ($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif ($appointment->status === 'confirmed')
                            bg-blue-100 text-blue-800
                        @elseif ($appointment->status === 'completed')
                            bg-green-100 text-green-800
                        @elseif ($appointment->status === 'cancelled')
                            bg-red-100 text-red-800
                        @else
                            bg-slate-100 text-slate-800 @endif
                    ">
                            {{ ucfirst($appointment->status) }}
                        </div>

                        @if (!in_array($appointment->status, ['completed', 'cancelled'], true))
                            <div class="flex flex-wrap gap-3">
                                <form action="{{ route('home.cancel', $appointment) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100"
                                        onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                        Cancel Appointment
                                    </button>
                                </form>

                                <a href="{{ route('home.reschedule', $appointment) }}"
                                    class="rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    Reschedule Appointment
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Appointment Schedule -->
            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Schedule</h2>
                </div>
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Date</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ $appointment->appointment_date->format('M d, Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-600">Time</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ $appointment->appointment_start_time->format('H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patient Information -->
            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Patient Information</h2>
                </div>
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Name</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ $appointment->patient->first_name }}
                                @if ($appointment->patient->middle_name)
                                    {{ $appointment->patient->middle_name }}
                                @endif
                                {{ $appointment->patient->last_name }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-600">Phone</p>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->patient->phone_number ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Gender</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ ucfirst($appointment->patient->gender) ?? 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-600">Birthdate</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ $appointment->patient->birthdate?->format('M d, Y') ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Information -->
            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Doctor Information</h2>
                </div>
                <div class="px-6 py-4 space-y-4">
                    @if ($appointment->doctor)
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <p class="text-sm font-medium text-slate-600">Doctor Name</p>
                                <p class="mt-1 text-base text-slate-900">{{ $appointment->doctor->first_name }}
                                    {{ $appointment->doctor->last_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-600">Specialty</p>
                                <p class="mt-1 text-base text-slate-900">{{ $appointment->doctor->specialty ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-600">License Number</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ $appointment->doctor->license_number ?? 'N/A' }}
                            </p>
                        </div>
                    @else
                        <div class="rounded-lg bg-amber-50 p-4 border border-amber-200">
                            <p class="text-sm text-amber-800">No doctor has been assigned to this appointment yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Service Information -->
            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Service Information</h2>
                </div>
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Service Name</p>
                        <p class="mt-1 text-base font-medium text-slate-900">{{ $appointment->service->service_name }}
                        </p>
                    </div>
                    @if ($appointment->service->description)
                        <div>
                            <p class="text-sm font-medium text-slate-600">Description</p>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->service->description }}</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Duration</p>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->service->duration_minutes }}
                                minutes
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-600">Price</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">
                                PHP {{ number_format($appointment->service->price, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </main>
</body>

</html>
