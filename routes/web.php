<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Dashboard::class)->name('dashboard');
Route::get('/books', \App\Livewire\BookManager::class)->name('books');
Route::get('/authors', \App\Livewire\AuthorManager::class)->name('authors');
Route::get('/categories', \App\Livewire\CategoryManager::class)->name('categories');
