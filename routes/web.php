
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

//halaman Login
Route::view('/login', 'auth.login')->name('login');

// proses Login
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
});

//halaman Register
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

//proses Register
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->name('register.store');

// Dashboard Mempelai
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/wishes/{id}/pin', [DashboardController::class, 'togglePin'])->name('wishes.pin');
Route::delete('/dashboard/wishes/{id}', [DashboardController::class, 'destroyWish'])->name('wishes.destroy');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');