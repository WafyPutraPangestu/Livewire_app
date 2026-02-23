<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email, $password;

    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ];
    }
    public function login()
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $this->addError('email', 'email atau password salah');
            return redirect()->back();
        }
        return redirect()->to('admin/dashboard');
    }
    public function messages(): array
    {
        return [
            'email.email' => 'email harus diisi dengan format email',
            'email.required' => 'email harus diisi',
            'password.required' => 'password harus diisi',
            'password.min' => 'password minimal 6 karakter',
            'password.password' => 'password salah'
        ];
    }

    public function render()
    {
        return view('livewire.login');
    }
}
