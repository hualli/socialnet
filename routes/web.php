<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Students\Index;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/students', Index::class)
    ->middleware(['auth', 'verified'])
    ->name('students.index');

require __DIR__.'/auth.php';
