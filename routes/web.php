<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('books', [\App\Http\Controllers\BookController::class, 'index'])->name('books.index');

    Route::middleware('role:admin|pustakawan')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('books', \App\Http\Controllers\BookController::class)->except(['index']);
        Route::resource('members', \App\Http\Controllers\MemberController::class);
        Route::resource('borrowings', \App\Http\Controllers\BorrowingController::class)->except(['edit', 'update', 'destroy']);
        Route::post('borrowings/{borrowing}/return', [\App\Http\Controllers\BorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::post('borrowings/{borrowing}/approve', [\App\Http\Controllers\BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('borrowings/{borrowing}/reject', [\App\Http\Controllers\BorrowingController::class, 'reject'])->name('borrowings.reject');
    });

    Route::middleware('role:siswa|guru')->group(function () {
        Route::post('books/{book}/request', [\App\Http\Controllers\BorrowingController::class, 'requestBorrow'])->name('books.request');
    });

    Route::middleware('role:admin|pustakawan|kepala_sekolah')->group(function () {
        Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back();
    })->name('notifications.read');
});

require __DIR__.'/auth.php';
