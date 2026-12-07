<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('projects.index'));

Route::get('/dashboard', fn () => redirect()->route('projects.index'))
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('projects.index'))->name('dashboard');
    Route::resource('projects', ProjectController::class);
    Route::get('/attachments/{attachment}/download', [ProjectController::class, 'downloadAttachment'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [ProjectController::class, 'destroyAttachment'])->name('attachments.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';