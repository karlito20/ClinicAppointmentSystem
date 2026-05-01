<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Slate&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="h-screen overflow-hidden flex flex-col gap-2">
    <div class="grid flex-1 min-h-0 gap-2 md:grid-cols-12">
        <aside class="min-h-0 md:col-span-3 lg:col-span-2 z-2 drop-shadow-xl">
            <div class="flex h-full flex-col border border-slate-200 bg-white p-3 md:p-4">
                <div class="flex flex-col gap-3 overflow-y-auto">
                    <div
                        class="border-b border-slate-200 pb-3 text-sm font-semibold uppercase tracking-[0.1em] text-center text-slate-600">
                        Dental Clinic
                    </div>

                    <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Main Menu</div>
                    <x-nav-link variant="sidebar" :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                    <x-nav-link variant="sidebar" :href="route('patients.index')" :active="request()->routeIs('patients')">Patients</x-nav-link>
                    <x-nav-link variant="sidebar" :href="route('appointments.index')" :active="request()->routeIs('appointments')">Appointments</x-nav-link>
                    @role('admin')
                        <x-nav-link variant="sidebar" :href="route('services')" :active="request()->routeIs('services')">Services</x-nav-link>
                        <x-nav-link variant="sidebar" :href="route('reports')" :active="request()->routeIs('reports')">Reports</x-nav-link>
                        <hr class="border-slate-200">
                        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500">Other</div>
                        <x-nav-link variant="sidebar" :href="route('access')" :active="request()->routeIs('access')">Access</x-nav-link>
                    @endrole
                </div>

                <div class="mt-auto pt-4">
                    <hr class="border-slate-200/80">

                    <div class="mt-3 flex flex-col gap-2">
                        @auth
                            <div class="px-3 py-2 text-xs text-slate-700">
                                <div class="font-semibold text-slate-900">{{ auth()->user()->username }}</div>
                                <div class="uppercase tracking-wide text-slate-500">
                                    {{ auth()->user()->role ?? 'User' }}
                                </div>
                            </div>
                        @endauth

                        <x-nav-link variant="sidebar" href="/">Back to Home</x-nav-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="group flex w-full items-center justify-between border border-transparent px-3 py-2 text-sm font-medium text-red-600 transition duration-150 ease-in-out hover:border-red-100 hover:bg-red-50 hover:text-red-700 active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                <span>Log Out</span>

                                <svg class="h-4 w-4 shrink-0 text-current opacity-60 transition-transform duration-150 ease-in-out group-hover:translate-x-1 group-hover:opacity-100"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex min-h-0 flex-col gap-2 md:col-span-9 lg:col-span-10">
            <div class="flex-1 min-h-0 overflow-auto p-4">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
