<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\StudentAuthController;


// Student registration and authentication
Route::prefix('student')->name('student.')->group(function () {

    // Registration
    Route::get('/register', [
        StudentRegistrationController::class,
        'showStart'
    ])->name('register');

    Route::post('/register/send-otp', [
        StudentRegistrationController::class,
        'sendOtp'
    ])->middleware('throttle:3,10')
      ->name('register.send-otp');

    // OTP verification
    Route::get('/register/verify', [
        StudentRegistrationController::class,
        'showVerify'
    ])->name('register.verify');

    Route::post('/register/verify', [
        StudentRegistrationController::class,
        'verifyOtp'
    ])->middleware('throttle:6,1')
      ->name('register.verify.submit');

    // Password creation
    Route::get('/register/password', [
        StudentRegistrationController::class,
        'showPassword'
    ])->name('register.password');

    Route::post('/register/complete', [
        StudentRegistrationController::class,
        'completeRegistration'
    ])->name('register.complete');

    // Login
    Route::get('/login', [
        StudentAuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        StudentAuthController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('login.submit');

    // Temporary student dashboard
    Route::get('/dashboard', function () {

        abort_unless(
            auth()->user()->role === 'student',
            403
        );

        return view('student-auth.dashboard');

    })->middleware('auth')
      ->name('dashboard');

    // Logout
    Route::post('/logout', [
        StudentAuthController::class,
        'logout'
    ])->middleware('auth')
      ->name('logout');

});