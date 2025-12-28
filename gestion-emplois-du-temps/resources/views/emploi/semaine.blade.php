@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Mon emploi du temps - Semaine du {{ $days[0]->format('d/m/Y') }} au {{ $days[6]->format('d/m/Y') }}</h1>

    <div class="mb-4">
        <a href="{{ route('emploi.index') }}" class="btn btn-outline-primary">Vue jour</a>
        <a href="{{ route('emploi.recherche') }}" class="btn btn-info ml-2">Rechercher salle/module disponible</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Heure</th>
                    @foreach($days as $day)
                        <th>{{ $day->format('l') }}<br><small>{{ $day->format('d/m') }}</small></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @for($heure = 8; $heure < 19; $heure++) <!-- De 8h à 18h, tu peux ajuster -->
                    <tr>
                        <td><strong>{{ sprintf('%02d:00', $heure) }} - {{ sprintf('%02d:00', $heure + 1) }}</strong></td>
                        @foreach($days as $day)
                            <td style="vertical-align: middle; min-height: 80px;">
                                @php
                                    $seancesDuJour = $seances->get($day->format('Y-m-d'), collect());
                                    $seanceTrouvee = $seancesDuJour->first(function($s) use ($heure) {
                                        return \Carbon\Carbon::parse($s->heure_debut)->hour == $heure;
                                    });
                                @endphp

                                @if($seanceTrouvee)
                                    <div class="p-2 bg-primary text-white rounded">
                                        <strong>{{ $seanceTrouvee->module->nom }}</strong><br>
                                        <small>
                                            {{ $seanceTrouvee->salle->nom }}<br>
                                            Prof. {{ $seanceTrouvee->professeur->prenom[0] }}. {{ $seanceTrouvee->professeur->nom }}
                                        </small>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>
@endsection