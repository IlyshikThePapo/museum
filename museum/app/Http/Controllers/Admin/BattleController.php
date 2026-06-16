<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Battle;
use Illuminate\Http\Request;

class BattleController extends Controller
{
    public function index()
    {
        $battles = Battle::orderBy('start_date', 'desc')->paginate(15);
        return view('admin.battles.index', compact('battles'));
    }

    public function create()
    {
        return view('admin.battles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:battles',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'result' => 'nullable|string',
            'description' => 'nullable|string',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        Battle::create($validated);

        return redirect()->route('admin.battles.index')
            ->with('success', 'Сражение добавлено');
    }

    public function edit($id)
    {
        $battle = Battle::findOrFail($id);
        return view('admin.battles.edit', compact('battle'));
    }

    public function update(Request $request, $id)
    {
        $battle = Battle::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:battles,slug,' . $id,
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'result' => 'nullable|string',
            'description' => 'nullable|string',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        $battle->update($validated);

        return redirect()->route('admin.battles.index')
            ->with('success', 'Сражение обновлено');
    }

    public function destroy($id)
    {
        $battle = Battle::findOrFail($id);
        $battle->delete();

        return redirect()->route('admin.battles.index')
            ->with('success', 'Сражение удалено');
    }
}