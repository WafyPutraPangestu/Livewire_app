<div>
    halaman index category admin
    <div class="">
        <a href="/admin/category/create" wire:navigate class="...">Category Create</a>

    </div>
    <div class="">

        <input type="text" wire:model.live="search" placeholder="Search category...">

        {{-- @foreach ($categories as $category)
            {{ $category->name }}
        @endforeach --}}

        {{ $categories->links() }}
    </div>
    {{-- @dd($categoryProduk) --}}
    @foreach ($categories as $items)
        <p>{{ $items->name }}</p>
    @endforeach
    {{ $categories->links() }}
</div>
