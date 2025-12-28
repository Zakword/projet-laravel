<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Module;
use App\Models\Seance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Tu pourras ajouter un middleware admin plus tard
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Exemples CRUD (tu peux en créer un par entité ou un seul gros)
    public function indexProfesseurs()
    {
        $professeurs = Professeur::all();
        return view('admin.professeurs.index', compact('professeurs'));
    }

    // ... Tu peux ajouter create/store/edit/update/destroy pour chaque entité

    public function indexSeances()
    {
        $seances = Seance::with(['module', 'professeur', 'groupe', 'salle'])->get();
        return view('admin.seances.index', compact('seances'));
    }

    public function createSeance()
    {
        $modules = Module::all();
        $professeurs = Professeur::all();
        $groupes = Groupe::all();
        $salles = Salle::all();
        return view('admin.seances.create', compact('modules', 'professeurs', 'groupes', 'salles'));
    }

    public function storeSeance(Request $request)
    {
        $request->validate([
            'module_id' => 'required',
            'professeur_id' => 'required',
            'groupe_id' => 'required',
            'salle_id' => 'required',
            'date' => 'required|date',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
        ]);

        $data = $request->all();

        // Vérification des conflits
        $conflits = Seance::where('date', $data['date'])
            ->where(function ($query) use ($data) {
                $query->whereBetween('heure_debut', [$data['heure_debut'], $data['heure_fin']])
                      ->orWhereBetween('heure_fin', [$data['heure_debut'], $data['heure_fin']])
                      ->orWhereRaw('? BETWEEN heure_debut AND heure_fin', [$data['heure_debut']])
                      ->orWhereRaw('? BETWEEN heure_debut AND heure_fin', [$data['heure_fin']]);
            })
            ->where(function ($query) use ($data) {
                $query->where('salle_id', $data['salle_id'])
                      ->orWhere('professeur_id', $data['professeur_id'])
                      ->orWhere('groupe_id', $data['groupe_id']);
            })
            ->exists();

        if ($conflits) {
            return back()->withErrors('Conflit détecté : salle, professeur ou groupe déjà occupé à cet horaire.');
        }

        Seance::create($data);

        return redirect()->route('admin.seances.index')->with('success', 'Séance créée avec succès.');
    }
}