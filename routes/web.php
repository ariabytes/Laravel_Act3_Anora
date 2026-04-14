<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Pest\Plugins\Profile;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rice
    Route::get('/rice_items', [ProfileController::class, 'index']);
    Route::post('/rice_items', [ProfileController::class, 'store']);
    Route::get('/suppliers/{id}/edit', [ProfileController::class, 'edit']);
    Route::put('/rice_items/{id}', [ProfileController::class, 'update']);
});

require __DIR__ . '/auth.php';
