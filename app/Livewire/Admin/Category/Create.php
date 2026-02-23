<?php

namespace App\Livewire\Admin\Category;

use App\Models\CategoryProduk;
use Livewire\Component;

class Create extends Component
{
    public $name;

    public function create()
    {
        $this->validate(
            [
                'name' => 'required | unique:category_produks,name'
            ],
            [
                'name.required' => 'Nama kategori harus diisi',
                'name.unique' => 'Nama kategori sudah ada'
            ]
        );

        CategoryProduk::create([
            'name' => $this->name
        ]);

        session()->flash('message', 'Kategori berhasil ditambahkan');
        return redirect()->route('admin.category.create');
    }
    public function render()
    {
        return view('livewire.admin.category.create');
    }
}
