<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', IndexController::class)->middleware('auth')->name('home');

Route::get('/login',[ IndexController::class, 'loginByIp'])->name('login');
