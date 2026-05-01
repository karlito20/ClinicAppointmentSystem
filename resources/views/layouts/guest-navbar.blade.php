<nav class="bg-white drop-shadow-md">
    <div class="flex border justify-between items-center py-3 px-12 md:px-32 lg:px-48 gap-4">
        <a href="/">
            <div class="lg:hidden md:hidden text-gray-700">Home</div>
            <div class="hidden lg:block md:block text-gray-700">Clinic Appointment System</div>
        </a>
        <div class="flex gap-4">
            <a href="{{ route('dashboard') }}"><x-secondary-button>Dashboard</x-secondary-button></a>
            @auth
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <x-secondary-button type="submit">Logout</x-secondary-button>
                </form>
            @endauth
        </div>
    </div>
</nav>
