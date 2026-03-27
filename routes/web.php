<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServerController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('servers.index');
});

Route::get('/servers', [ServerController::class, 'index'])->name('servers.index');
Route::get('/servers/{server}', [ServerController::class, 'show'])->name('servers.show');

Route::get('/search', [ServerController::class, 'search'])->name('servers.search');
Route::get('/category', [ServerController::class, 'filter'])->name('servers.filter');


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [ServerController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Servers CRUD
    Route::get('/servers/create', [ServerController::class, 'create'])->name('servers.create');
    Route::post('/servers', [ServerController::class, 'store'])->name('servers.store');

    Route::get('/servers/{server}/edit', [ServerController::class, 'edit'])->name('servers.edit');
    Route::put('/servers/{server}', [ServerController::class, 'update'])->name('servers.update');
    Route::delete('/servers/{server}', [ServerController::class, 'destroy'])->name('servers.destroy');

    // Actions
    Route::post('/servers/{server}/bump', [ServerController::class, 'bump'])->name('servers.bump');
    Route::post('/servers/{server}/vip', [ServerController::class, 'vip'])->name('servers.vip');
});

require __DIR__.'/auth.php';