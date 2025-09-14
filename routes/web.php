<?php

use App\Http\Controllers\TTSController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TTSController::class, 'index']);
Route::post('/tts', [TTSController::class, 'generate'])->name('tts.generate');
