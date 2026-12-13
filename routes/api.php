<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('settings')->middleware('auth:sanctum')->name('settings.')->group(function () {
    Route::put('theme', Api\Settings\ThemeController::class)->name('theme');
    Route::put('search', Api\Settings\SearchController::class)->name('search');
    Route::put('dev', Api\Settings\DevController::class)->name('dev');
    Route::put('mail', Api\Settings\MailController::class)->name('mail');
    Route::put('link', [Api\Settings\LinkController::class, 'create'])->name('link');
    Route::delete('link/{link}', [Api\Settings\LinkController::class, 'destroy'])->name('link.remove');
});
