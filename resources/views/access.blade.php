<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Access</h1>
            <p class="text-sm text-slate-600">Create a new access account and review all registered users below.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <section class="lg:col-span-1">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-slate-900">Create Account</h2>
                        <p class="mt-1 text-sm text-slate-600">Choose a role, then assign a doctor only when needed.</p>
                    </div>

                    <form method="POST" action="{{ route('access.store') }}" class="space-y-5">
                        @csrf

                        <div class="space-y-2">
                            <x-input-label for="role" :value="__('Role')" />
                            <select id="role" name="role"
                                class="w-full border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-0">
                                <option value="admin">Admin</option>
                                <option value="doctor">Doctor</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="doctor_id" :value="__('Doctor ID')" />
                            <select id="doctor_id" name="doctor_id"
                                class="w-full border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-0"
                                disabled>
                                <option value="">Select a doctor</option>
                                @forelse ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->id }} - {{ $doctor->first_name }} {{ $doctor->last_name }} |
                                        {{ $doctor->specialty }}
                                    </option>
                                @empty
                                    <option value="" disabled>No available doctors</option>
                                @endforelse
                            </select>
                            <p class="text-xs text-slate-500">Disabled automatically when Admin is selected.</p>
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="username" :value="__('Username')" />
                            <x-text-input id="username" class="block w-full" type="text" name="username"
                                :value="old('username')" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('username')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="block w-full" type="password" name="password" required
                                autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="password_confirmation" class="block w-full" type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end pt-2">
                            <x-primary-button class="ms-4">
                                {{ __('Register') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="lg:col-span-2">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">All Users</h2>
                            <p class="mt-1 text-sm text-slate-600">A complete list of access accounts in the system.</p>
                        </div>
                        <div class="rounded border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                            {{ $users->count() }} total
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">ID</th>
                                    <th class="px-4 py-3 font-semibold">Username</th>
                                    <th class="px-4 py-3 font-semibold">Role</th>
                                    <th class="px-4 py-3 font-semibold">Doctor</th>
                                    <th class="px-4 py-3 font-semibold">Created</th>
                                    <th class="px-4 py-3 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3">{{ $user->id }}</td>
                                        <td class="px-4 py-3 font-medium text-slate-900">{{ $user->username }}</td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="inline-flex items-center border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium uppercase tracking-wide text-slate-700">
                                                {{ $user->role ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($user->doctor)
                                                <div class="space-y-1">
                                                    <div class="font-medium text-slate-900">
                                                        {{ $user->doctor->first_name }} {{ $user->doctor->last_name }}
                                                    </div>
                                                    <div class="text-xs text-slate-500">{{ $user->doctor->specialty }}
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-slate-500">Not assigned</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ $user->created_at?->format('M d, Y') }}</td>
                                        <td class="px-4 py-3">
                                            <button type="button"
                                                class="open-edit-modal border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                                data-user-id="{{ $user->id }}"
                                                data-username="{{ $user->username }}">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">
                                            No users found.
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

    <div id="edit-user-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/40" id="modal-overlay"></div>

        <div class="relative mx-auto mt-20 w-full max-w-md border border-slate-200 bg-white p-6 shadow-lg">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Edit User</h3>
                    <p class="text-sm text-slate-600">
                        Update password or remove account for
                        <span id="modal-username" class="font-medium text-slate-800">-</span>.
                    </p>
                </div>
                <button type="button" id="close-modal-top"
                    class="border border-slate-300 px-2 py-1 text-xs text-slate-700 hover:bg-slate-50">
                    Close
                </button>
            </div>

            <form method="POST" action="{{ route('access.update') }}"
                class="space-y-3 border-t border-slate-200 pt-4">
                @csrf
                <input type="hidden" name="user_id" id="modal-user-id-password">

                <div class="space-y-2">
                    <x-input-label for="modal_password" :value="__('New Password')" />
                    <x-text-input id="modal_password" class="block w-full" type="password" name="password"
                        autocomplete="new-password" required />
                </div>

                <div class="space-y-2">
                    <x-input-label for="modal_password_confirmation" :value="__('Confirm New Password')" />
                    <x-text-input id="modal_password_confirmation" class="block w-full" type="password"
                        name="password_confirmation" autocomplete="new-password" required />
                </div>

                <div class="pt-1">
                    <x-primary-button>
                        Change Password
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('access.destroy') }}" class="mt-4 border-t border-slate-200 pt-4">
                @csrf
                <input type="hidden" name="user_id" id="modal-user-id-delete">

                <button type="submit"
                    class="border border-red-300 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                    Delete User
                </button>
            </form>

            {{-- <div class="mt-4 flex justify-end border-t border-slate-200 pt-4">
                <button type="button" id="close-modal-bottom"
                    class="border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                    Close
                </button>
            </div> --}}
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('role');
        const doctorSelect = document.getElementById('doctor_id');
        const editUserModal = document.getElementById('edit-user-modal');
        const modalOverlay = document.getElementById('modal-overlay');
        const modalUsername = document.getElementById('modal-username');
        const modalUserIdPassword = document.getElementById('modal-user-id-password');
        const modalUserIdDelete = document.getElementById('modal-user-id-delete');
        const openEditButtons = document.querySelectorAll('.open-edit-modal');
        const closeModalTop = document.getElementById('close-modal-top');
        const closeModalBottom = document.getElementById('close-modal-bottom');

        function toggleDoctorSelect() {
            const isAdmin = roleSelect.value === 'admin';
            doctorSelect.disabled = isAdmin;
            doctorSelect.required = !isAdmin;

            if (isAdmin) {
                doctorSelect.value = '';
            }
        }

        function openModal(userId, username) {
            modalUsername.textContent = username;
            modalUserIdPassword.value = userId;
            modalUserIdDelete.value = userId;
            editUserModal.classList.remove('hidden');
        }

        function closeModal() {
            editUserModal.classList.add('hidden');
        }

        roleSelect.addEventListener('change', toggleDoctorSelect);
        openEditButtons.forEach((button) => {
            button.addEventListener('click', () => {
                openModal(button.dataset.userId, button.dataset.username);
            });
        });

        modalOverlay.addEventListener('click', closeModal);
        closeModalTop.addEventListener('click', closeModal);
        closeModalBottom.addEventListener('click', closeModal);

        toggleDoctorSelect();
    </script>
</x-app-layout>
