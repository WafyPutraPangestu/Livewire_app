<form wire:submit.prevent="register">
    <label for="name">Nama Lengkap</label>
    <input type="text" wire:model="name" placeholder="nama lengkap"
        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    @error('name')
        {{ $message }}
    @enderror
    <label for="email">Email</label>
    <input type="email" wire:model="email" placeholder="email"
        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    @error('email')
        {{ $message }}
    @enderror
    <label for="password">Password</label>
    <input type="password" wire:model="password" placeholder="password"
        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    @error('password')
        {{ $message }}
    @enderror
    <label for="password_confirmed">Konfirmasi password</label>
    <input type="password" wire:model="password_confirmed" placeholder="konfirmasi password"
        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    @error('password_confirmed')
        {{ $message }}
    @enderror

    <button type="submit"
        class="w-full bg-blue-500 mt-2 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-600 transition duration-300">Register</button>
</form>
