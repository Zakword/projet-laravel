<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::all();
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('admin.modules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:modules,nom',
            'volume_horaire' => 'nullable|integer|min:1',
        ]);

        Module::create($request->all());

        return redirect()->route('admin.modules.index')->with('success', 'Module ajouté avec succès.');
    }

    public function edit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    public function update(Request $request, Module $module)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:modules,nom,' . $module->id,
            'volume_horaire' => 'nullable|integer|min:1',
        ]);

        $module->update($request->all());

        return redirect()->route('admin.modules.index')->with('success', 'Module modifié avec succès.');
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return redirect()->route('admin.modules.index')->with('success', 'Module supprimé.');
    }
}