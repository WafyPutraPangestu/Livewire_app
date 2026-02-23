<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Symfony\Component\Mime\Email;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmed;



    public function register()
    {
        $credential = $this->validate(
            [
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6|same:password_confirmed',
                'password_confirmed' => 'required',

            ],
            [
                'name.required' => 'nama harus diisi',
                'email.required' => 'email harus diisi',
                'email.email' => 'email salah harap menggunakan emailyang benar',
                'password.required' => 'password harus diisi',
                'password.min' => 'password minimal 6 karakter',

            ]
        );

        User::create([
            'name' => $credential['name'],
            'email' => $credential['email'],
            'password' => bcrypt($credential['password'])
        ]);
        return redirect()->route('login');
    }
    public function render()
    {
        return view('livewire.register');
    }
}
