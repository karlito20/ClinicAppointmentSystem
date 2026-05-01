<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Services</h1>
            <p class="text-sm text-slate-600">Manage clinic services with the table as the primary focus.</p>
        </div>

        <section>
            <div class="border border-slate-200 bg-white shadow-sm">
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                    <div>
                        <h2 class="text-lg font-semibold">Services List</h2>
                        <p class="text-xs text-slate-200">Primary view for all configured clinic services.</p>
                    </div>
                    <div
                        class="rounded border border-slate-500 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-100">
                        {{ $services->count() }} total
                    </div>
                </div>

                <div class="max-h-[460px] overflow-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-semibold">ID</th>
                                <th class="px-4 py-3 font-semibold">Service</th>
                                <th class="px-4 py-3 font-semibold">Description</th>
                                <th class="px-4 py-3 font-semibold">Price</th>
                                <th class="px-4 py-3 font-semibold">Duration</th>
                                <th class="px-4 py-3 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                            @forelse ($services as $service)
                                <tr class="odd:bg-white even:bg-slate-50/70 hover:bg-blue-50/40">
                                    <td class="px-4 py-3">{{ $service->id }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $service->service_name }}</td>
                                    <td class="px-4 py-3">
                                        <div class="max-w-sm truncate text-slate-600"
                                            title="{{ $service->description }}">
                                            {{ $service->description }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-slate-900">
                                        PHP {{ number_format($service->price, 2) }}</td>
                                    <td class="px-4 py-3">{{ $service->duration_minutes }} min</td>
                                    <td class="px-4 py-3">
                                        <button type="button"
                                            class="open-edit-modal border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                            data-service-id="{{ $service->id }}"
                                            data-service-name="{{ $service->service_name }}"
                                            data-description="{{ $service->description }}"
                                            data-price="{{ $service->price }}"
                                            data-duration="{{ $service->duration_minutes }}">
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">
                                        No services found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section>
            <div class="border border-slate-200 bg-slate-50 p-6 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-slate-900">Create Service</h2>
                    <p class="mt-1 text-sm text-slate-600">Add a new offering to the services table above.</p>
                </div>

                <form method="POST" action="{{ route('services.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <x-input-label for="create_service_name" :value="__('Service Name')" />
                            <x-text-input id="create_service_name" class="block w-full" type="text"
                                name="service_name" :value="old('service_name')" required autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('service_name')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="create_price" :value="__('Price')" />
                            <x-text-input id="create_price" class="block w-full" type="number" name="price"
                                step="0.01" min="0" :value="old('price')" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div class="space-y-2 md:col-span-2">
                            <x-input-label for="create_description" :value="__('Description')" />
                            <textarea id="create_description" name="description" rows="4"
                                class="w-full border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-0">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="create_duration_minutes" :value="__('Duration (Minutes)')" />
                            <x-text-input id="create_duration_minutes" class="block w-full" type="number"
                                name="duration_minutes" min="1" :value="old('duration_minutes')" required />
                            <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-2">
                        <x-primary-button class="ms-4">
                            {{ __('Save Service') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="edit-service-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/40" id="modal-overlay"></div>

        <div class="relative mx-auto mt-16 w-full max-w-md border border-slate-200 bg-white p-6 shadow-lg">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Edit Service</h3>
                    <p class="text-sm text-slate-600">
                        Update details for <span id="modal-service-name" class="font-medium text-slate-800">-</span>.
                    </p>
                </div>
                <button type="button" id="close-modal-top"
                    class="border border-slate-300 px-2 py-1 text-xs text-slate-700 hover:bg-slate-50">
                    Close
                </button>
            </div>

            <form method="POST" action="#" class="space-y-4 border-t border-slate-200 pt-4">
                @csrf
                <input type="hidden" name="service_id" id="modal-service-id-edit">

                <div class="space-y-2">
                    <x-input-label for="modal_service_name" :value="__('Service Name')" />
                    <x-text-input id="modal_service_name" class="block w-full" type="text" name="service_name"
                        required />
                </div>

                <div class="space-y-2">
                    <x-input-label for="modal_description" :value="__('Description')" />
                    <textarea id="modal_description" name="description" rows="4"
                        class="w-full border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-0"></textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <x-input-label for="modal_price" :value="__('Price')" />
                        <x-text-input id="modal_price" class="block w-full" type="number" name="price"
                            step="0.01" min="0" required />
                    </div>

                    <div class="space-y-2">
                        <x-input-label for="modal_duration_minutes" :value="__('Duration (Minutes)')" />
                        <x-text-input id="modal_duration_minutes" class="block w-full" type="number"
                            name="duration_minutes" min="1" required />
                    </div>
                </div>

                <div class="pt-1">
                    <x-primary-button>
                        Save Changes
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="#" class="mt-4 border-t border-slate-200 pt-4">
                @csrf
                @method('DELETE')
                <input type="hidden" name="service_id" id="modal-service-id-delete">

                <button type="submit"
                    class="border border-red-300 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                    Delete Service
                </button>
            </form>
        </div>
    </div>

    <script>
        const editServiceModal = document.getElementById('edit-service-modal');
        const modalOverlay = document.getElementById('modal-overlay');
        const modalServiceName = document.getElementById('modal-service-name');
        const modalServiceIdEdit = document.getElementById('modal-service-id-edit');
        const modalServiceIdDelete = document.getElementById('modal-service-id-delete');
        const modalServiceNameInput = document.getElementById('modal_service_name');
        const modalDescriptionInput = document.getElementById('modal_description');
        const modalPriceInput = document.getElementById('modal_price');
        const modalDurationInput = document.getElementById('modal_duration_minutes');
        const openEditButtons = document.querySelectorAll('.open-edit-modal');
        const closeModalTop = document.getElementById('close-modal-top');
        const closeModalBottom = document.getElementById('close-modal-bottom');

        function openModal(button) {
            modalServiceName.textContent = button.dataset.serviceName;
            modalServiceIdEdit.value = button.dataset.serviceId;
            modalServiceIdDelete.value = button.dataset.serviceId;
            modalServiceNameInput.value = button.dataset.serviceName;
            modalDescriptionInput.value = button.dataset.description;
            modalPriceInput.value = button.dataset.price;
            modalDurationInput.value = button.dataset.duration;
            editServiceModal.classList.remove('hidden');
        }

        function closeModal() {
            editServiceModal.classList.add('hidden');
        }

        openEditButtons.forEach((button) => {
            button.addEventListener('click', () => openModal(button));
        });

        modalOverlay.addEventListener('click', closeModal);
        closeModalTop.addEventListener('click', closeModal);
        closeModalBottom.addEventListener('click', closeModal);
    </script>
</x-app-layout>
