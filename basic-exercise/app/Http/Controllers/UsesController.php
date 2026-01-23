<?php

namespace App\Http\Controllers;

use App\Models\Thing;
use App\Models\Place;
use App\Models\User;
use App\Models\Uses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function assign(Thing $thing)
    {
        $users = User::where('id', '!=', Auth::id())->get();
        $places = Place::all();
        
        return view('uses.assign', compact('thing', 'users', 'places'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'thing_id' => 'required',
        'user_id' => 'required',
        'place_id' => 'required',
        'amount' => 'required|integer|min:1',
    ]);

    if (!isset($data['amount'])) {
        $data['amount'] = 1;
    }

    $thing = Thing::findOrFail($data['thing_id']);

    Uses::where('thing_id', $data['thing_id'])->delete();

    Uses::create([
        'thing_id' => $data['thing_id'],
        'user_id' => $data['user_id'],
        'place_id' => $data['place_id'],
        'amount' => $data['amount']
    ]);

    return redirect()->route('things.show', $thing)->with('success', 'Вещь размещена');
}

//     public function store(Request $request)
// {
//     dd([
//         'request_data' => $request->all(),
//         'thing_exists' => Thing::find($request->thing_id),
//         'user_exists' => User::find($request->user_id),
//         'place_exists' => Place::find($request->place_id)
//     ]);
// }

    public function destroy(Uses $use)
    {
        $use->delete();
        return redirect()->back()->with('success', 'Удалено');
    }

    public function myUses()
    {
        $uses = Auth::user()->uses()->with('thing', 'place')->get();
        return view('uses.my-uses', compact('uses'));
    }
}