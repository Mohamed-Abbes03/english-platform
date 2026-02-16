<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GamificationController;



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);



Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});




Route::middleware(['auth'])->group(function () {

    Route::get('/quiz', [GamificationController::class, 'quiz']);
    Route::post('/submit-quiz', [GamificationController::class, 'submitQuiz']);
    Route::get('/leaderboard', [GamificationController::class, 'leaderboard']);

});




Route::middleware(['auth', 'instructor'])->group(function () {

    Route::get('/instructor', [GamificationController::class, 'instructorPanel']);
    Route::post('/instructor/add', [GamificationController::class, 'storeQuestion']);
    Route::delete('/instructor/delete/{id}', [GamificationController::class, 'deleteQuestion']);

});




Route::get('/', function () {

    if (auth()->check()) {
        return redirect('/dashboard');
    }

    return redirect('/login');
});
