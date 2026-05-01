<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Slate&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        @include('layouts.guest-navbar')
    </header>
    <main>
        <div class="lg:mx-48 md:mx-32 mx-12 my-12">
            <div class="text-2xl md:text-4xl font-bold text-slate-900 break-words">Create Appointment</div>

            <div class="my-6">
                <div class="text-xs font-medium text-slate-600 mb-2">Step 4 of 4</div>
                <div class="w-full border rounded-full h-4 bg-white">
                    <div class="w-full h-full bg-emerald-600 rounded-full"></div>
                </div>

                <div class="w-full border my-2 bg-white p-6 rounded">
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-emerald-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <div class="text-2xl font-bold text-slate-900">Appointment Created Successfully</div>

                        <p class="text-slate-700 max-w-xl">
                            Your appointment has been created successfully. Please save your appointment ID to check
                            your booking status later.
                        </p>

                        <div class="w-full max-w-md border border-slate-200 rounded bg-slate-50 px-6 py-5">
                            <div class="text-sm font-medium text-slate-600 mb-1">Appointment ID</div>
                            <div class="text-2xl font-bold tracking-wide text-slate-900">{{ $appointment_id }}</div>
                        </div>

                        <div class="mt-2">
                            <a href="{{ route('home') }}">
                                <x-primary-button>Back to Home</x-primary-button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
