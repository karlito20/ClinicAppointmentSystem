<nav class="border px-4 py-2">
    <div class="flex justify-between items-center gap-4">
        <a href="/">Home</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
