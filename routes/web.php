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

    return view('monkeys.index', compact('monkeys'));
});

Route::get('/monkeys/{slug}', function (string $slug) {
    //fetch record with id
    return view('monkeys.show', ["id" => $slug]);
});
