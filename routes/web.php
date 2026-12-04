
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\WeddingController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\InvitationController;

// 1. LANDING PAGE
Route::get('/', function () {
    return view('landing.index');
});

// 2. AUTH (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// 3. FORM WEDDING (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/wedding/edit', [WeddingController::class, 'edit'])->name('wedding.edit');
    Route::post('/wedding/couple', [WeddingController::class, 'updateCouple'])->name('wedding.update.couple');
    Route::post('/wedding/event', [WeddingController::class, 'updateEvent'])->name('wedding.update.event');
    Route::post('/wedding/notes', [WeddingController::class, 'updateNotes'])->name('wedding.update.notes');
    Route::post('/wedding/story', [WeddingController::class, 'updateStory'])->name('wedding.update.story');
    Route::post('/wedding/photo', [WeddingController::class, 'uploadPhoto'])->name('wedding.upload.photo');
    Route::delete('/wedding/photo/{index}', [WeddingController::class, 'deletePhoto'])->name('wedding.delete.photo');
    Route::post('/wedding/template', [WeddingController::class, 'updateTemplate'])->name('wedding.update.template');
    Route::post('/wedding/generate-link', [WeddingController::class, 'generateLink'])->name('wedding.generate.link');
    Route::get('/wedding/dashboard', [WeddingController::class, 'dashboard'])->name('wedding.dashboard');
});

// 4. HALAMAN TAMU
Route::get('/u/{slug}', [InvitationController::class, 'show'])->name('invitation.show');

// 5. PROSES RSVP DAN GUESTBOOK
Route::post('/undangan/{weddingId}/rsvp', [RsvpController::class, 'store'])
    ->name('rsvp.store');
