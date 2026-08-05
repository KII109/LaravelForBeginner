<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonkeyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/monkeys', [MonkeyController::class, 'index']);


Route::get('/monkeys/create', function () {
    return view('monkeys.create');
});

Route::get('/monkeys/{id}', function ($id) {
    //fetch record with id
    return view('monkeys.show', ["id" => $id]);
});
