<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', [PageController::class, 'about']);

Route::get('TugasHome', function() {
    return view ('TugasHome');
});
Route::get('TugasCatalog', function() {
    return view ('TugasCatalog');
});
Route::get('profiles', [TugasController::class, 'index']);
Route::post('/profiles/store', [TugasController::class, 'store'])->middleware('auth');
Route::get('/profiles/create', [TugasController::class, 'create'])->middleware('auth');

//Route register
Route::get('/register', [AuthController::class, 'registerform']) ->name('register');
Route::post('/register', [AuthController::class, 'register']);

//Route login
Route::get('/login', [AuthController::class, 'loginform']) ->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

//Route logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


