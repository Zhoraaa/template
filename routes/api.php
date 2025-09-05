<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WordController;

Route::get('/words', [WordController::class, 'index'])->name('home');
Route::get('/random_word', [WordController::class, 'random_word'])->name('random_word');
