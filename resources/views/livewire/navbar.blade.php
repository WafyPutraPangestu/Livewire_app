<header class="bg-blue-400 py-4 px-2 ">
    <nav class="flex space-x-4 justify-center text-white text-xl">
        @guest
            <a href="/login" wire:navigate class="...">Login</a>
            <a href="/register" wire:navigate class="...">Register</a>

        @endguest
        <a href="/" wire:navigate class="..."> Home</a>

        @can('admin')
            <a href="/admin/dashboard" wire:navigate class="...">Dashboard</a>
            <a href="/admin/category/create" wire:navigate class="...">Category Create</a>
        @endcan
        @auth
            <a href="/admin/dashboard" wire:navigate class="...">Dashboard</a>
            <form wire:submit.prevent='logout'>

                <button type="submit" class="cursor-pointer">logout</button>
            </form>
        @endauth
    </nav>
</header>
