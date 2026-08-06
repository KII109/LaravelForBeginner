<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonkeyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/monkeys', [MonkeyController::class, 'index'])->name('monkeys.index');

Route::get('/monkeys/create', [MonkeyController::class, 'create'])->name('monkeys.create');

Route::get('/monkeys/{monkey}', [MonkeyController::class, 'show'])->name('monkeys.show');

Route::post('/monkeys', [MonkeyController::class, 'store'])->name('monkeys.store');

Route::delete('/monkeys/{monkey}', [MonkeyController::class, 'destroy'])->name('monkeys.destroy');
