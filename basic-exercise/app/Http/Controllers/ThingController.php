<?php

namespace App\Http\Controllers;

use App\Models\Thing;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();
        $things = Thing::where('master', $userId)
                      ->orWhereHas('users', function($query) use ($userId) {
                          $query->where('user_id', $userId);
                      })
                      ->with('owner', 'places', 'users')
                      ->get();
        
        return view('things.index', compact('things'));
    }

    public function create()
    {
        return view('things.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'wrnt' => 'nullable|date',
        ]);

        Thing::create([
            ...$validated,
            'master' => Auth::id(),
        ]);

        return redirect()->route('things.index')
                         ->with('success', 'Вещь успешно создана');
    }

    public function show(Thing $thing)
    {
        // Простая проверка прав
        if ($thing->master !== Auth::id() && !$thing->users->contains(Auth::id())) {
            abort(403, 'У вас нет доступа к этой вещи');
        }
        
        $thing->load('owner', 'uses.user', 'uses.place');
        return view('things.show', compact('thing'));
    }

    public function edit(Thing $thing)
    {
        if ($thing->master !== Auth::id()) {
            abort(403, 'Вы не можете редактировать эту вещь');
        }
        
        return view('things.edit', compact('thing'));
    }

    public function update(Request $request, Thing $thing)
    {
        if ($thing->master !== Auth::id()) {
            abort(403, 'Вы не можете редактировать эту вещь');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'wrnt' => 'nullable|date',
        ]);

        $thing->update($validated);

        return redirect()->route('things.index')
                         ->with('success', 'Вещь успешно обновлена');
    }

    public function destroy(Thing $thing)
    {
        if ($thing->master !== Auth::id()) {
            abort(403, 'Вы не можете удалить эту вещь');
        }
        
        $thing->delete();
        
        return redirect()->route('things.index')
                         ->with('success', 'Вещь успешно удалена');
    }
}