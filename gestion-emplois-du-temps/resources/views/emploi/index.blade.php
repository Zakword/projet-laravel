@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Mon emploi du temps - {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</h1>

    <div class="mb-4">
        <a href="{{ route('emploi.semaine') }}" class="btn btn-outline-primary">Vue semaine</a>
        <a href="{{ route('emploi.recherche') }}" class="btn btn-info ml-2">Rechercher salle/module disponible</a>
    </div>

    <!-- Navigation jour précédent/suivant -->
    <div class="mb-4">
        <a href="{{ route('emploi.index', ['date' => \Carbon\Carbon::parse($date)->subDay()->format('Y-m-d')]) }}" class="btn btn-secondary">← Jour précédent</a>
        <a href="{{ route('emploi.index') }}" class="btn btn-primary mx-2">Aujourd'hui</a>
        <a href="{{ route('emploi.index', ['date' => \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d')]) }}" class="btn btn-secondary">Jour suivant →</a>
    </div>

    @if($seances->count() > 0)
        <div class="row">
            @foreach($seances as $seance)
                <div class="col-md-6 mb-4">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <strong>{{ $seance->heure_debut }} - {{ $seance->heure_fin }}</strong>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $seance->module->nom }}</h5>
                            <p class="card-text">
                                <strong>Professeur :</strong> {{ $seance->professeur->nom }} {{ $seance->professeur->prenom }}<br>
                                <strong>Salle :</strong> {{ $seance->salle->nom }}<br>
                                <strong>Groupe :</strong> {{ $seance->groupe->nom }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            Aucune séance prévue ce jour.
        </div>
    @endif
</div>
@endsection