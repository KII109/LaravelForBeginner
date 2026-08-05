<?php

namespace App\Http\Controllers;

use App\Models\Monkey;
use App\Models\Dojo;
use Illuminate\Http\Request;


class MonkeyController extends Controller
{
    public function index() {
        // route --> /ninjas/
        $monkeys =  Monkey::with('dojo')->orderBy('created_at', 'desc')->paginate(10);

        return view('monkeys.index', ["monkeys" => $monkeys]);
    }

    public function show($id) {
        // route --> /ninjas/{id}
        $monkey = Monkey::with('dojo')->findOrFail($id);

        return view('monkeys.show', ["monkey" => $monkey]);
    }

    public function create() {
        // route --> /ninjas/create
        $dojos = Dojo::all();

        return view('monkeys.create', ["dojos" => $dojos]);
    }

    public function store() {
        // --> /ninjas/ (POST)
        // hanlde POST request to store a new ninja record in table
    }

    public function destroy($id) {
        // --> /ninjas/{id} (DELETE)
        // handle delete request to delete a ninja record from table
    }

    // edit() and update() for edit view and update requests
    // we won't be using these routes
}
