<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::all();
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('admin.professeurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:professeurs,email',
        ]);

        Professeur::create($request->all());

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur ajouté avec succès.');
    }

    public function edit(Professeur $professeur)
    {
        return view('admin.professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:professeurs,email,' . $professeur->id,
        ]);

        $professeur->update($request->all());

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur modifié avec succès.');
    }

    public function destroy(Professeur $professeur)
    {
        $professeur->delete();
        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur supprimé.');
    }
}