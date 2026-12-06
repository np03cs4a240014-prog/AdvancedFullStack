
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Student routes
Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');

Route::resource('students', StudentController::class);

// Protected course routes
Route::middleware('auth')->group(function () {

    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    Route::resource('courses', CourseController::class);

});
