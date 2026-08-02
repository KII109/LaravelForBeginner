<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/monkeys', function () {
    $monkeys = [
        ["name" => 'Linh Minh Thạch Hầu', "skill" => "75", "id" => 1],
        ["name" => 'Lục Nhĩ Mỹ Hầu', "skill" => "45", "id" => 2],
    ];

    return view('monkeys.index', ['greeting'=>'Hello', "monkeys" => $monkeys]);
});


Route::get('/monkeys/create', function () {
    return view('monkeys.create');
});

Route::get('/monkeys/{id}', function ($id) {
    //fetch record with id
    return view('monkeys.show', ["id" => $id]);
});
