@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Rechercher des salles ou modules disponibles</h1>

    <form action="{{ route('emploi.recherche.post') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required value="{{ old('date') }}">
            </div>
            <div class="col-md-4">
                <label>Heure de début</label>
                <input type="time" name="heure_debut" class="form-control" required value="{{ old('heure_debut') }}">
            </div>
            <div class="col-md-4">
                <label>Heure de fin</label>
                <input type="time" name="heure_fin" class="form-control" required value="{{ old('heure_fin') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-4">Rechercher</button>
    </form>
</div>
@endsection