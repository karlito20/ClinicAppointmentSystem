<x-app-layout>
    @php
        $statusStyles = [
            'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
            'scheduled' => 'border-blue-200 bg-blue-50 text-blue-700',
            'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'cancelled' => 'border-rose-200 bg-rose-50 text-rose-700',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">
        <div class="space-y-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Appointments</h1>
                    <p class="mt-1 text-sm text-slate-600">Track appointment details, assigned doctors, and current
                        status.</p>
                </div>
            </div>
        </div>

        <section class="border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('appointments.index') }}" class="grid gap-4 lg:grid-cols-12">
                <div class="space-y-2 lg:col-span-5">
                    <label for="search" class="text-sm font-medium text-slate-700">Search</label>
                    <input id="search" type="search" name="search" value="{{ $search ?? '' }}"
                        placeholder="Search ID, patient, doctor, service, or phone number"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                </div>

                <div class="space-y-2 lg:col-span-2">
                    <label for="date" class="text-sm font-medium text-slate-700">Date</label>
                    <input id="date" type="date" name="date" value="{{ $date ?? '' }}"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                </div>

                <div class="space-y-2 lg:col-span-2">
                    <label for="time" class="text-sm font-medium text-slate-700">Time</label>
                    <input id="time" type="time" name="time" value="{{ $time ?? '' }}"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                </div>

                <div class="space-y-2 lg:col-span-2">
                    <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                    <select id="status" name="status"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                        <option value="all"
                            {{ ($status ?? '') === 'all' || ($status ?? '') === '' ? 'selected' : '' }}>All</option>
                        <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="scheduled" {{ ($status ?? '') === 'scheduled' ? 'selected' : '' }}>Scheduled
                        </option>
                        <option value="completed" {{ ($status ?? '') === 'completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2 lg:col-span-1">
                    <button type="submit"
                        class="inline-flex h-11 items-center justify-center border border-slate-300 bg-slate-900 px-4 text-sm font-medium text-white hover:bg-slate-800">
                        Filter
                    </button>
                </div>
            </form>
        </section>

        <div class="border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                <div>
                    <h2 class="text-lg font-semibold">Appointments Table</h2>
                    <p class="text-xs text-slate-200">All appointment records loaded from the database.</p>
                </div>
                <div
                    class="rounded border border-slate-500 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-100">
                    {{ $appointments->total() }} total
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Patient</th>
                            <th class="px-4 py-3 font-semibold">Doctor</th>
                            <th class="px-4 py-3 font-semibold">Service</th>
                            <th class="px-4 py-3 font-semibold">Date & Time</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        @forelse ($appointments as $appointment)
                            @php
                                $statusClass =
                                    $statusStyles[$appointment->status] ??
                                    'border-slate-200 bg-slate-50 text-slate-700';
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/70 hover:bg-blue-50/40">
                                <td class="px-4 py-3">{{ $appointment->id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $appointment->patient?->first_name }} {{ $appointment->patient?->last_name }}
                                </td>
                                <td class="px-4 py-3">
                                    @role('admin')
                                        @if ($appointment->doctor === null)
                                            <form action="{{ route('appointments.setDoctor', $appointment) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="doctor_id" onchange="this.form.submit()"
                                                    class="min-w-40 rounded border-slate-300 bg-white px-2 py-1 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                                                    <option value="">Not assigned</option>
                                                    @forelse ($doctors as $doctor)
                                                        <option value="{{ $doctor->id }}">
                                                            {{ $doctor->first_name }} {{ $doctor->last_name }}
                                                        </option>
                                                    @empty
                                                        <option value="" disabled>No available doctors</option>
                                                    @endforelse
                                                </select>
                                            </form>
                                        @else
                                            {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}
                                        @endif
                                    @endrole
                                    @role('doctor')
                                        {{ $appointment->doctor ? $appointment->doctor->first_name . ' ' . $appointment->doctor->last_name : 'Not assigned' }}
                                    @endrole
                                </td>
                                <td class="px-4 py-3">{{ $appointment->service?->service_name }}</td>
                                <td class="px-4 py-3">
                                    {{ $appointment->appointment_date->format('Y-m-d') }} at
                                    {{ $appointment->appointment_start_time->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    @if (in_array($appointment->status, ['completed', 'cancelled']))
                                        <span
                                            class="inline-flex items-center border px-2.5 py-1 text-xs font-medium uppercase tracking-wide {{ $statusClass }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    @else
                                        @role('admin')
                                            <form action="{{ route('appointments.setStatus', $appointment) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()"
                                                    class="min-w-36 rounded border px-2 py-1 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0 {{ $statusClass }}">
                                                    <option value="pending"
                                                        {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending
                                                    </option>
                                                    <option value="scheduled"
                                                        {{ $appointment->status === 'scheduled' ? 'selected' : '' }}>
                                                        Scheduled</option>
                                                    <option value="completed">Completed</option>
                                                    <option value="cancelled">Cancelled</option>
                                                </select>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex items-center border px-2.5 py-1 text-xs font-medium uppercase tracking-wide {{ $statusClass }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        @endrole
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('appointments.edit', $appointment) }}">
                                        <x-secondary-button type="button">Edit</x-secondary-button>
                                    </a>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-slate-500">
                                        No appointments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $appointments->links() }}
            </div>
        </div>
    </x-app-layout>
