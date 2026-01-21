<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/about-us', [PublicController::class, 'aboutUs'])->name('about-us');
Route::get('/markets', [PublicController::class, 'markets'])->name('markets');
Route::get('/about-us/detail/{name}', [PublicController::class, 'aboutUsDetail'])->name('about-us-detail');
Route::get('/service/detail/{name}', [PublicController::class, 'marketsDetail'])->name('markets-detail');
