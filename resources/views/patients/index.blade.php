<x-app-layout>
    @php
        $isAdmin = auth()->user()->isAdmin();
        $search = request('search');
        $genderFilter = request('gender');
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Patients</h1>
                    <p class="mt-1 text-sm text-slate-600">View patient records and open the full details page for
                        appointments and history.</p>
                </div>

                @if ($isAdmin)
                    <a href="{{ route('patients.create') }}">
                        <x-primary-button>Add New Patient</x-primary-button>
                    </a>
                @endif
            </div>
        </div>

        <section class="border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('patients.index') }}" class="grid gap-4 lg:grid-cols-12">
                <div class="space-y-2 lg:col-span-5">
                    <label for="search" class="text-sm font-medium text-slate-700">Search</label>
                    <input id="search" type="search" name="search" value="{{ $search }}"
                        placeholder="Search by name or phone number"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                </div>

                <div class="space-y-2 lg:col-span-3">
                    <label for="gender" class="text-sm font-medium text-slate-700">Gender</label>
                    <select id="gender" name="gender"
                        class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                        <option value="">All</option>
                        <option value="M" {{ $genderFilter === 'M' ? 'selected' : '' }}>Male</option>
                        <option value="F" {{ $genderFilter === 'F' ? 'selected' : '' }}>Female</option>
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
                    <h2 class="text-lg font-semibold">Patients Table</h2>
                    <p class="text-xs text-slate-200">All patient records loaded from the database.</p>
                </div>
                <div
                    class="rounded border border-slate-500 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-100">
                    {{ $patients->total() }} total
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Gender</th>
                            <th class="px-4 py-3 font-semibold">Birthdate</th>
                            <th class="px-4 py-3 font-semibold">Phone Number</th>
                            <th class="px-4 py-3 font-semibold">Appointments</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        @forelse ($patients as $patient)
                            <tr class="odd:bg-white even:bg-slate-50/70 hover:bg-blue-50/40">
                                <td class="px-4 py-3">{{ $patient->id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $patient->first_name }}
                                    {{ $patient->middle_name ? $patient->middle_name . ' ' : '' }}{{ $patient->last_name }}
                                </td>
                                <td class="px-4 py-3">{{ $patient->gender }}</td>
                                <td class="px-4 py-3">{{ $patient->birthdate?->format('M d, Y') }}</td>
                                <td class="px-4 py-3">{{ $patient->phone_number }}</td>
                                <td class="px-4 py-3">{{ $patient->appointments_count }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('patients.show', $patient) }}">
                                            <x-secondary-button type="button">View</x-secondary-button>
                                        </a>

                                        @if ($isAdmin)
                                            <a href="{{ route('patients.edit', $patient) }}">
                                                <x-primary-button type="button">Edit</x-primary-button>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-slate-500">
                                    No patients found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $patients->links() }}
        </div>
    </div>
</x-app-layout>
