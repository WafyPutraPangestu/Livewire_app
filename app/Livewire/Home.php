<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{

    public $data = "test";


    public function render()
    {
        return view('livewire.home');
    }
}
