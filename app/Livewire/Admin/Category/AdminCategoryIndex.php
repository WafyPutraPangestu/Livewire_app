<?php

namespace App\Livewire\Admin\Category;

use App\Models\CategoryProduk;
use Livewire\Component;
use Livewire\WithPagination;

class AdminCategoryIndex extends Component
{
    use WithPagination;

    public $search = '';
    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage(); // supaya balik ke page 1 saat search
    }

    public function render()
    {
        $categories = CategoryProduk::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(2);

        return view('livewire.admin.category.admin-category-index', [
            'categories' => $categories,
        ]);
    }
}
