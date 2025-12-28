@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Résultats de disponibilité</h1>
    <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
    <p><strong>Créneau :</strong> {{ $heure_debut }} - {{ $heure_fin }}</p>

    <hr>

    <h3>Salles disponibles ({{ $sallesDisponibles->count() }})</h3>
    @if($sallesDisponibles->count() > 0)
        <ul class="list-group">
            @foreach($sallesDisponibles as $salle)
                <li class="list-group-item">{{ $salle->nom }} (Capacité : {{ $salle->capacite ?? 'N/A' }})</li>
            @endforeach
        </ul>
    @else
        <p class="text-danger">Aucune salle disponible à cet horaire.</p>
    @endif

    <hr>

    <h3>Modules disponibles ({{ $modulesDisponibles->count() }})</h3>
    @if($modulesDisponibles->count() > 0)
        <ul class="list-group">
            @foreach($modulesDisponibles as $module)
                <li class="list-group-item">{{ $module->nom }} (Volume horaire : {{ $module->volume_horaire ?? 'N/A' }}h)</li>
            @endforeach
        </ul>
    @else
        <p>Tous les modules ont déjà une séance ce jour.</p>
    @endif

    <a href="{{ route('emploi.recherche') }}" class="btn btn-secondary mt-4">Nouvelle recherche</a>
</div>
@endsection