<?php

use App\Http\Controllers\VoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/', 'call');
Route::post('/call', [VoiceController::class, 'initiateCall'])->name('initiate_call');
