<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('home'));
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('/home/register', [HomeController::class, 'register'])->name('register');

Route::get('/terms', fn () => view('terms'))->name('terms');
