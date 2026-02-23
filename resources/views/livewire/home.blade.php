<div>
    @can('admin')
        <h1 class="text-3xl font-bold">Admin</h1>
    @endcan
    <h1 class="text-3xl font-bold">Home</h1>
    <h1 class="text-3xl font-bold">{{ $data }}</h1>
    <p class="mt-2 text-gray-600">Selamat datang di halaman Home!</p>
</div>
