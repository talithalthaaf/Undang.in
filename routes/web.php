
<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\WeddingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 

Route::get('/', function () {
    return view('welcome');
});

// feature auth
Route::view('/login', 'auth.login')->name('login');

// ROUTE LOGIN SEMENTARA (hapus kalau sistem auth sudah di merge ke main)
//Route::post('/login', function (Request $request) {
    //$credentials = $request->validate([
        //'email' => ['required', 'email'],
        //'password' => ['required'],
    //]);

    //if (Auth::attempt($credentials)) {
        //$request->session()->regenerate();
        //return redirect()->intended('/wedding/edit'); 
   // }

   // return back()->withErrors([
        ///'email' => 'Email atau password yang dimasukkan salah.',
    //])->onlyInput('email');
//})->name('login.store');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');


// feature form wedding (hanya untuk yang login)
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
    
    // route dashboard pengantin 
    Route::get('/wedding/dashboard', [WeddingController::class, 'dashboard'])->name('wedding.dashboard');
});

// route tamu membuka link /u/nama-unik
Route::get('/u/{slug}', [WeddingController::class, 'showInvitation'])->name('invitation.show');