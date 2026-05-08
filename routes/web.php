<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//kelola buku (pustakawan)
Route::middleware(['auth', 'role:pustakawan'])->group(function(){
    Route::view('/kelolabuku', 'kelolabuku');
    Route::view('/kelolarak', 'kelolarak');
});

// middleware -> memastikan user yg akses itu yg sudah login
Route::middleware('auth')->group(function(){
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
});

require __DIR__.'/auth.php';
