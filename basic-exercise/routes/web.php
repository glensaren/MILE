<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ThingController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\UsesController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::resource('things', ThingController::class);
    
    Route::resource('places', PlaceController::class);
    
    Route::get('things/{thing}/assign', [UsesController::class, 'assign'])->name('uses.assign');
    Route::post('uses', [UsesController::class, 'store'])->name('uses.store');
    Route::delete('uses/{use}', [UsesController::class, 'destroy'])->name('uses.destroy');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('my-assigned-things', [UsesController::class, 'myUses'])->name('uses.my');