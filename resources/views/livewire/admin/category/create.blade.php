<div>
    <form wire:submit.prevent='create'>
        <label for="name">Nama Category</label>
        <input type="text" id="name" wire:model='name' class="border border-gray-300 rounded-md p-2 w-full">
        @error('name')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror

        <button type="submit" class="py-2 px-5 bg-blue-400/50 rounded-2xl mt-2">Buat</button>
    </form>
</div>
