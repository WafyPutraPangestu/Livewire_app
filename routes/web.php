<?php

use App\Livewire\Admin\Dashboard\Index;
use App\Livewire\Home;
use App\Livewire\Login;
use App\Livewire\Navbar;
use App\Livewire\Register;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class);
Route::middleware('guest')->group(function () {
  Route::get('/login', Login::class)->name('login');
  Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
  Route::post('logout', Navbar::class);
});

Route::middleware('admin')->group(function () {
  Route::get('admin/dashboard', Index::class);
});
