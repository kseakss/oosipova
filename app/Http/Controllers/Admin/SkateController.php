<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skate;
use Illuminate\Http\Request;

class SkateController extends Controller
{
    public function index()
    {
        $skates = Skate::all();
        return view('admin.skates.index', compact('skates'));
    }

    public function create()
    {
        return view('admin.skates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'model' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'sizes' => 'required|array',
            'quantity' => 'required|integer|min:0'
        ]);

        Skate::create([
            'model' => $request->model,
            'brand' => $request->brand,
            'sizes' => $request->sizes,
            'quantity' => $request->quantity,
            'is_active' => true
        ]);

        return redirect()->route('admin.skates.index')->with('success', 'Коньки добавлены');
    }

    public function edit(Skate $skate)
    {
        return view('admin.skates.edit', compact('skate'));
    }

    public function update(Request $request, Skate $skate)
    {
        $request->validate([
            'model' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'sizes' => 'required|array',
            'quantity' => 'required|integer|min:0'
        ]);

        $skate->update($request->all());
        return redirect()->route('admin.skates.index')->with('success', 'Коньки обновлены');
    }

    public function destroy(Skate $skate)
    {
        $skate->delete();
        return redirect()->route('admin.skates.index')->with('success', 'Коньки удалены');
    }
}