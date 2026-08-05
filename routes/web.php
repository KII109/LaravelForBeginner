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
    $students = [
        ['id' => 1, 'name' => 'Lan', 'birthday' => '2004-09-20', 'gender' => 'female', 'age' => 18],
        ['id' => 2, 'name' => 'Minh', 'birthday' => '2005-05-13', 'gender' => 'male', 'age' => 17],
        ['id' => 3, 'name' => 'Ngoc', 'birthday' => '2002-11-23', 'gender' => 'female', 'age' => 20],
        ['id' => 4, 'name' => 'Bao', 'birthday' => '1997-02-12', 'gender' => 'male', 'age' => 25],
        ['id' => 5, 'name' => 'Tuan', 'birthday' => '2007-02-04', 'gender' => 'male', 'age' => 15]
    ];

    return view('monkeys.index', ['greeting'=>'Hello', "monkeys" => $monkeys]);
});

Route::get('/monkeys/{id}', function ($id) {
    //fetch record with id
    return view('monkeys.show', ["id" => $id]);
});
