<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RsvpController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk mengirim RSVP dan Guestbook sekaligus
Route::post('/undangan/{weddingId}/rsvp', [RsvpController::class, 'store'])
    ->name('rsvp.store');