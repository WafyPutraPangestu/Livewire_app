<header class="bg-blue-400 py-4 px-2 ">
    <nav class="flex space-x-4 justify-center text-white text-xl">
        <a href="/" wire:navigate class="..."> Home</a>
        <a href="/login" wire:navigate class="...">Login</a>
        <a href="/register" wire:navigate class="...">Register</a>

        @can('admin')
            <a href="/admin/dashboard" wire:navigate class="...">Dashboard</a>
        @endcan
        @auth
            <a href="/admin/dashboard" wire:navigate class="...">Dashboard</a>
            <button wire:submit.prevent='logout'>logout</button>
        @endauth
    </nav>
</header>
