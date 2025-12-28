<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Salle;
use App\Models\Module;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmploiDuTempsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        // Correction importante : récupère la date depuis le segment d'URL {date?}
        $date = $request->route('date') ?? Carbon::today()->format('Y-m-d');

        $query = Seance::with(['module', 'professeur', 'groupe', 'salle']);

        if ($user->isProfesseur() && $user->professeur) {
            $query->where('professeur_id', $user->professeur_id);
        } elseif ($user->isEtudiant() && $user->groupe) {
            $query->where('groupe_id', $user->groupe_id);
        }
        // Admin voit tout → pas de filtre

        $seances = $query->where('date', $date)
            ->orderBy('heure_debut')
            ->get();

        return view('emploi.index', compact('seances', 'date'));
    }

    public function semaine()
    {
        $user = auth()->user();
        $start = Carbon::today()->startOfWeek(); // Lundi par défaut
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $days[] = $start->copy()->addDays($i);
        }

        $query = Seance::with(['module', 'professeur', 'groupe', 'salle']);

        if ($user->isProfesseur() && $user->professeur) {
            $query->where('professeur_id', $user->professeur_id);
        } elseif ($user->isEtudiant() && $user->groupe) {
            $query->where('groupe_id', $user->groupe_id);
        }

        $seances = $query->whereBetween('date', [$start, $start->copy()->addDays(6)])
            ->get()
            ->groupBy('date');

        return view('emploi.semaine', compact('days', 'seances'));
    }

    public function rechercheDisponibilite()
    {
        return view('emploi.recherche');
    }

    public function postRechercheDisponibilite(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
        ]);

        $date = $request->date;
        $heure_debut = $request->heure_debut;
        $heure_fin = $request->heure_fin;

        // Détection des salles occupées pendant le créneau
        $sallesOccupees = Seance::where('date', $date)
            ->where(function ($query) use ($heure_debut, $heure_fin) {
                $query->whereBetween('heure_debut', [$heure_debut, $heure_fin])
                      ->orWhereBetween('heure_fin', [$heure_debut, $heure_fin])
                      ->orWhereRaw('? BETWEEN heure_debut AND heure_fin', [$heure_debut])
                      ->orWhereRaw('? BETWEEN heure_debut AND heure_fin', [$heure_fin]);
            })
            ->pluck('salle_id');

        $sallesDisponibles = Salle::whereNotIn('id', $sallesOccupees)->get();

        // Modules déjà utilisés ce jour-là
        $modulesOccupes = Seance::where('date', $date)->pluck('module_id')->unique();
        $modulesDisponibles = Module::whereNotIn('id', $modulesOccupes)->get();

        return view('emploi.resultats_recherche', compact(
            'date', 'heure_debut', 'heure_fin',
            'sallesDisponibles', 'modulesDisponibles'
        ));
    }
}