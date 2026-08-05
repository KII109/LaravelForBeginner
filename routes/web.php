<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonkeyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/monkeys', [MonkeyController::class, 'index']);

Route::get('/monkeys/create', [MonkeyController::class, 'create']);

Route::get('/monkeys/{id}', [MonkeyController::class, 'show']);
