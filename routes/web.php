<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;


// Public route
Route::get('/', function () {
    return view('welcome');
});


// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});


// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout route
    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');

    })->name('logout');


    // Course search route
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');


    // Student data route
    Route::get(
        'students/data',
        [StudentController::class, 'data']
    )->name('students.data');


    // Resource routes
    Route::resource('courses', CourseController::class);

    Route::resource('students', StudentController::class);

});