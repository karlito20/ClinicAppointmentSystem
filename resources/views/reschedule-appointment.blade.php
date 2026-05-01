<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    @include('layouts.guest-navbar')
    <main>
        <div class="mx-auto max-w-4xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Reschedule Appointment</h1>
                        <p class="mt-1 text-sm text-slate-600">Appointment #{{ $appointment->id }}</p>
                    </div>

                    <a href="{{ route('home.show', ['id' => $appointment->id]) }}"
                        class="rounded bg-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">
                        ← Back
                    </a>
                </div>
            </div>

            <div class="border border-slate-200 bg-white shadow-sm rounded-lg">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">New Schedule</h2>
                    <p class="text-xs text-slate-500">Choose a new date and time for this appointment.</p>
                </div>

                <form action="{{ route('home.reschedule.update', $appointment) }}" method="POST" class="space-y-6 p-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <x-input-label for="appointment_date" value="Appointment Date" />
                            <x-text-input id="appointment_date" name="appointment_date" type="date"
                                class="block w-full"
                                value="{{ old('appointment_date', \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('Y-m-d')) }}"
                                required />
                            <x-input-error :messages="$errors->get('appointment_date')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="appointment_start_time" value="Appointment Time" />
                            @php
                                $selectedTime = old(
                                    'appointment_start_time',
                                    \Illuminate\Support\Carbon::parse($appointment->appointment_start_time)->format(
                                        'H:00',
                                    ),
                                );
                                $startHour = 8;
                                $endHour = 17;
                            @endphp
                            <select id="appointment_start_time" name="appointment_start_time"
                                class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                                <option value="">Select time</option>
                                @for ($h = $startHour; $h <= $endHour; $h++)
                                    @php($value = sprintf('%02d:00', $h))
                                    <option value="{{ $value }}"
                                        {{ $selectedTime === $value ? 'selected' : '' }}>{{ $value }}</option>
                                @endfor
                            </select>
                            <x-input-error :messages="$errors->get('appointment_start_time')" class="mt-2" />
                        </div>
                    </div>

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Changing the appointment date and time the appointment will have to be approved again.
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
                        <a href="{{ route('home.show', ['id' => $appointment->id]) }}">
                            <x-secondary-button type="button">Cancel</x-secondary-button>
                        </a>
                        <x-primary-button type="submit">Save New Schedule</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
