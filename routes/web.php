<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;

// test page
Route::get('/test', function () {
    return view('test');
});

// home = books list
Route::get('/', [BookController::class, 'index']);

// book CRUD
Route::resource('books', BookController::class);

// user dashboard & buy action
Route::get('/dashboard', [BookController::class, 'userDashboard'])->name('dashboard');
Route::post('books/{book}/buy', [BookController::class, 'buy'])->name('books.buy');
// additional book ajax endpoints
Route::post('books/{book}/regenerate-cover', [BookController::class, 'regenerateCover'])->name('books.regenerateCover');
Route::post('books/{book}/adjust-stock', [BookController::class, 'adjustStock'])->name('books.adjustStock');
Route::get('books/{book}/preview-svg', [BookController::class, 'previewSvg'])->name('books.previewSvg');

// borrow routes
Route::get('books/{book}/borrow', [BorrowController::class, 'create'])->name('borrow.create');
Route::post('books/{book}/borrow', [BorrowController::class, 'store'])->name('borrow.store');

Route::get('borrow/{borrowRecord}/return', [BorrowController::class, 'returnForm'])->name('borrow.returnForm');
Route::post('borrow/{borrowRecord}/return', [BorrowController::class, 'returnSubmit'])->name('borrow.returnSubmit');
