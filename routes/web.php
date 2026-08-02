<?php

use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/contacto', [DestinationController::class, 'contact'])->name('destinations.contact');
Route::post('/contacto', [DestinationController::class, 'storeContact'])->name('destinations.contact.store');
