<div>

    @auth
        <p>Welcome, {{ Auth::user()->name }}!</p>
        <p> {{ Auth::user()->role }}</p>
    @endauth

    <h1 class="text-3xl font-bold">Home</h1>
    <h1 class="text-3xl font-bold">{{ $data }}</h1>
    <p class="mt-2 text-gray-600">Selamat datang di halaman Home!</p>
</div>
