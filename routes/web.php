<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/monkeys', function () {
    $monkeys = [
        ["name" => 'Linh Minh Thạch Hầu', "skill" => "Phân thân", "id" => 1],
        ["name" => 'Lục Nhĩ Mỹ Hầu', "skill" => "Tiên đoán", "id" => 2],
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
