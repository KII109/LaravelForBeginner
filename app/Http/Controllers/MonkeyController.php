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

    public function store(Request $request) {
        // --> /ninjas/ (POST)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:20|max:1000',
            'dojo_id' => 'required|exists:dojos,id'
        ]);

        Monkey::create($validated);

        return redirect()->route('monkeys.index')->with('success', 'Monkey Created');
    }

    public function destroy($id) {
        // --> /ninjas/{id} (DELETE)

        $monkey = Monkey::findOrFail($id);
        $monkey->delete();
        return redirect()->route('monkeys.index')->with('success', 'Monkey Deleted');
    }

    // edit() and update() for edit view and update requests
    // we won't be using these routes
}
