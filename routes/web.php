<?php

use App\Livewire\CreateSupport;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('support', \App\Livewire\Support\ListSupport::class)->name('support.list');
Route::get('admin/support', \App\Livewire\Support\AdminListSupport::class)->middleware('can:isAdmin')->name('support.admin');
Route::get('support/{support}', \App\Livewire\Support\DetailSupport::class)->name('support.show');


require __DIR__.'/settings.php';
