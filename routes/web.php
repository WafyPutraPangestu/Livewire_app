<?php

use App\Livewire\Admin\Category\AdminCategoryIndex;
use App\Livewire\Admin\Category\Create;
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
  Route::get('admin/category/create', Create::class)
    ->name('admin.category.create');
  Route::get('admin/category/index', AdminCategoryIndex::class)->name('admin.category.index');
  Route::post('admin/category/create', Create::class);
});

Route::middleware('user')->group(function () {});
