<?php
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect()->route('books.index'); });

// للحماية حسب طلب السؤال
Route::middleware('auth.basic')->group(function () {
    Route::resource('books', BookController::class);
    Route::get('delete-book/{id}', [BookController::class, 'softDelete'])->name('books.softDelete');
});