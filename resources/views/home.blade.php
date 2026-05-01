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
    <header>
        @include('layouts.guest-navbar')
    </header>
    <main>
        <div class="lg:mx-48 md:mx-32 mx-12 my-12">
            <div class="text-1xl md:text-3xl lg:text-3xl font-bold text-gray-800 break-words">Dental Appointments</div>

            <div class="flex flex-col items-center my-12 gap-6">
                <div class="w-1/2 text-justify font-light">To view the status of your appointment, enter the
                    6-digit Appointment ID that
                    was generated when you created an appointment. Please avoid making multiple appointments repeatedly
                    as they are
                    subject for approval before an appointment is scheduled, thank you.</div>
                <div class="flex flex-col items-center">
                    <x-input-label class="self-start">{{ __('Appointment ID:') }}</x-input-label>
                    <div>
                        <form action="{{ route('home.show') }}" method="get">
                            <x-text-input name="id" placeholder="––––––" required />
                            <button class="p-2 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35m1.6-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    @if (session('error'))
                        <div class="text-red-500 mt-2">{{ session('error') }}</div>
                    @endif
                </div>
                <hr class="w-1/2 border-gray-300">
                <div class="text-sm text-gray-800">Or</div>
                <div><a href="{{ route('home.create') }}">
                        <x-primary-button>Create an Appointment</x-primary-button>
                    </a></div>
            </div>
        </div>
    </main>
</body>

</html>
