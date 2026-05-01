<x-app-layout>
    @php
        $statusStyles = [
            'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
            'scheduled' => 'border-blue-200 bg-blue-50 text-blue-700',
            'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'cancelled' => 'border-rose-200 bg-rose-50 text-rose-700',
        ];
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Dashboard</h1>
            <p class="text-sm text-slate-600">Overview of today's clinic activity and this month's projected totals.</p>
        </div>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Appointments Today</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">{{ $appointmentsTodayCount }}</div>
                <p class="mt-2 text-sm text-slate-600">Scheduled for {{ now()->format('M d, Y') }}</p>
            </div>

            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Total Patients</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">{{ $totalPatients }}</div>
                <p class="mt-2 text-sm text-slate-600">Registered in the system</p>
            </div>

            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Predicted Revenue</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">PHP {{ number_format($predictedRevenue, 2) }}</div>
                <p class="mt-2 text-sm text-slate-600">Projected for {{ $monthStart->format('F Y') }}</p>
            </div>

            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Services This Month</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">{{ $predictedServicesThisMonth }}</div>
                <p class="mt-2 text-sm text-slate-600">Appointments booked this month</p>
            </div>
        </section>

        <section class="border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                <div>
                    <h2 class="text-lg font-semibold">Quick Shortcuts</h2>
                    <p class="text-xs text-slate-200">Fast access to common clinic pages.</p>
                </div>
            </div>

            <div class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('appointments.index') }}"
                    class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                    Appointments
                </a>
                <a href="{{ route('patients.index') }}"
                    class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                    Patients
                </a>
                <a href="{{ route('reports') }}"
                    class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                    Reports
                </a>
                <a href="{{ route('home.create') }}"
                    class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                    New Appointment
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('services') }}"
                        class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                        Services
                    </a>
                    <a href="{{ route('access') }}"
                        class="border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-white">
                        Access
                    </a>
                @endif
            </div>
        </section>

        <section class="border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                <div>
                    <h2 class="text-lg font-semibold">Today's Appointments</h2>
                    <p class="text-xs text-slate-200">Appointments scheduled for {{ now()->format('M d, Y') }}.</p>
                </div>
                <div
                    class="rounded border border-slate-500 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-100">
                    {{ $todaysAppointments->count() }} total
                </div>
            </div>

            <div class="max-h-[520px] overflow-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Patient</th>
                            <th class="px-4 py-3 font-semibold">Doctor</th>
                            <th class="px-4 py-3 font-semibold">Service</th>
                            <th class="px-4 py-3 font-semibold">Time</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        @forelse ($todaysAppointments as $appointment)
                            @php
                                $statusClass =
                                    $statusStyles[$appointment->status] ??
                                    'border-slate-200 bg-slate-50 text-slate-700';
                            @endphp

                            <tr class="odd:bg-white even:bg-slate-50/70 hover:bg-blue-50/40">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $appointment->patient?->first_name }} {{ $appointment->patient?->last_name }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $appointment->doctor ? $appointment->doctor->first_name . ' ' . $appointment->doctor->last_name : 'Not assigned' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">
                                        {{ $appointment->service?->service_name ?? 'No service' }}</div>
                                    <div class="text-xs text-slate-500">
                                        @if ($appointment->service)
                                            PHP {{ number_format($appointment->service->price, 2) }} •
                                            {{ $appointment->service->duration_minutes }} min
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    {{ $appointment->appointment_start_time->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center border px-2.5 py-1 text-xs font-medium uppercase tracking-wide {{ $statusClass }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                    No appointments scheduled for today.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
