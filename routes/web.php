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
    // lihat
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // print
    Route::get('/books/print', [BookController::class, 'print'])->name('books.print');
});

//kelola buku (pustakawan)
Route::middleware(['auth', 'role:pustakawan'])->group(function(){
    Route::view('/kelolabuku', 'kelolabuku');
    Route::view('/kelolarak', 'kelolarak');
});

// middleware -> memastikan user yg akses itu yg sudah login dan role pustakawan
Route::middleware(['auth', 'role:pustakawan'])->group(function(){
    //create
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books/store', [BookController::class, 'store'])->name('books.store');


    //edit
    Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::match(['put', 'patch'], '/books/{id}', [BookController::class, 'update'])->name('books.update');

    // hapus
    Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');



});

require __DIR__.'/auth.php';
