<?php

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

Route::controller(App\Http\Controllers\PersonController::class)
    ->prefix('person')->name('person.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{person}/view', 'view')->name('view');
        Route::get('/{person}/edit', 'edit')->name('edit');
        Route::put('/{person}/update', 'update')->name('update');
        Route::delete('/{person}/destroy', 'destroy')->name('destroy');
});

Route::controller(App\Http\Controllers\BusinessController::class)
    ->prefix('business')->name('business.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{business}/view', 'view')->name('view');
        Route::get('/{business}/edit', 'edit')->name('edit');
        Route::put('/{business}/update', 'update')->name('update');
        Route::delete('/{business}/destroy', 'destroy')->name('destroy');
});


Route::controller(App\Http\Controllers\TaskController::class)
    ->prefix('task')->name('task.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/{task}/complete', 'complete')->name('complete');
});

require __DIR__.'/auth.php';
