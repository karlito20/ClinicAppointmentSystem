<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">
        <div class="space-y-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                        {{ $method === 'PATCH' ? 'Edit Patient' : 'Create Patient' }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">Maintain patient records in the same clean clinic layout used
                        across the app.</p>
                </div>

                <a href="{{ route('patients.index') }}">
                    <x-secondary-button type="button">Back to Patients</x-secondary-button>
                </a>
            </div>
        </div>

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="xl:col-span-2">
                <div class="border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                        <h2 class="text-lg font-semibold">Patient Information</h2>
                        <p class="text-xs text-slate-200">Enter or update the patient details below.</p>
                    </div>

                    <form action="{{ $action }}" method="POST" class="space-y-6 p-5">
                        @csrf
                        @if ($method === 'PATCH')
                            @method('PATCH')
                        @endif

                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="space-y-2">
                                <x-input-label for="first_name" value="First Name" />
                                <x-text-input id="first_name" name="first_name" type="text" class="block w-full"
                                    value="{{ old('first_name', $patient->first_name ?? '') }}" required />
                                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <x-input-label for="middle_name" value="Middle Name" />
                                <x-text-input id="middle_name" name="middle_name" type="text" class="block w-full"
                                    value="{{ old('middle_name', $patient->middle_name ?? '') }}" />
                                <x-input-error :messages="$errors->get('middle_name')" class="mt-2" />
                            </div>

                            <div class="space-y-2 md:col-span-2">
                                <x-input-label for="last_name" value="Last Name" />
                                <x-text-input id="last_name" name="last_name" type="text" class="block w-full"
                                    value="{{ old('last_name', $patient->last_name ?? '') }}" required />
                                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <x-input-label for="gender" value="Gender" />
                                <select id="gender" name="gender"
                                    class="block w-full border-slate-300 bg-white text-slate-900 shadow-sm focus:border-slate-400 focus:ring-0">
                                    <option value="">Select Gender</option>
                                    <option value="M"
                                        {{ old('gender', $patient->gender ?? '') === 'M' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="F"
                                        {{ old('gender', $patient->gender ?? '') === 'F' ? 'selected' : '' }}>Female
                                    </option>
                                </select>
                                <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <x-input-label for="birthdate" value="Birthdate" />
                                <x-text-input id="birthdate" name="birthdate" type="date" class="block w-full"
                                    value="{{ old('birthdate', isset($patient->birthdate) ? $patient->birthdate->format('Y-m-d') : '') }}"
                                    required />
                                <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
                            </div>

                            <div class="space-y-2 md:col-span-2">
                                <x-input-label for="phone_number" value="Phone Number" />
                                <x-text-input id="phone_number" name="phone_number" type="text" class="block w-full"
                                    value="{{ old('phone_number', $patient->phone_number ?? '') }}" required />
                                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
                            <x-primary-button type="submit">
                                {{ $method === 'PATCH' ? 'Update Patient' : 'Create Patient' }}
                            </x-primary-button>
                        </div>
                    </form>

                    @if ($method === 'PATCH')
                        <div class="border-t border-slate-200 px-5 py-5">
                            <form action="{{ route('patients.destroy', $patient) }}" method="POST"
                                class="flex justify-end">
                                @csrf
                                @method('DELETE')
                                <x-danger-button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this patient?')">
                                    Delete Patient
                                </x-danger-button>
                            </form>
                        </div>
                    @endif
                </div>
            </section>

            <aside class="space-y-8 xl:col-span-1">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Tips</h2>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <p>Use a clear first and last name so the patient is easy to find in searches.</p>
                        <p>Middle name is optional and can be left blank.</p>
                        <p>Birthdate and phone number are required for patient records.</p>
                    </div>
                </div>

                @if ($method === 'PATCH')
                    <div class="border border-rose-200 bg-rose-50 p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-rose-900">Danger Zone</h2>
                        <p class="mt-2 text-sm text-rose-700">Deleting this patient will remove the record permanently.
                        </p>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
