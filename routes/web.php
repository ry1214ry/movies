<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\NewsController;

// Show login form
Route::get('/login', [AuthWebController::class, 'showLoginForm'])->name('login');

// Process login
Route::post('/login', [AuthWebController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// Protected dashboard
Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::get('/', function () {
    return view('welcome');
});


Route::get('/news', [NewsController::class, 'index'])->name('news.index');
