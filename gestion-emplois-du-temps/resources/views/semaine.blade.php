@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Emploi du temps - Semaine</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Heure</th>
                @foreach($days as $day)
                    <th>{{ $day->format('l d/m') }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @for($h = 8; $h < 18; $h++)
                <tr>
                    <td>{{ sprintf('%02d:00', $h) }} - {{ sprintf('%02d:00', $h+1) }}</td>
                    @foreach($days as $day)
                        <td>
                            @foreach($seances->get($day->format('Y-m-d'), collect()) as $seance)
                                @if(\Carbon\Carbon::parse($seance->heure_debut)->hour == $h)
                                    <strong>{{ $seance->module->nom }}</strong><br>
                                    {{ $seance->salle->nom }}<br>
                                    Prof: {{ $seance->professeur->nom }}
                                @endif
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection