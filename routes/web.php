<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'tasks')->name('tasks');
Route::livewire('/daily', 'daily')->name('daily');
Route::livewire('/about', 'about')->name('about');
