<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
