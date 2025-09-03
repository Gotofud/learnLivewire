<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test',App\Livewire\Test::class)->name('test');
Route::get('/post',App\Livewire\Posts\Index::class)->name('posts.index');
Route::get('/create', App\Livewire\Posts\Create::class)->name('posts.create');
Route::get('/update/{id}', App\Livewire\Posts\Update::class)->name('posts.update');
