@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une nouvelle séance</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.seances.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Module</label>
            <select name="module_id" class="form-control" required>
                @foreach($modules as $module)
                    <option value="{{ $module->id }}">{{ $module->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Professeur</label>
            <select name="professeur_id" class="form-control" required>
                @foreach($professeurs as $prof)
                    <option value="{{ $prof->id }}">{{ $prof->nom }} {{ $prof->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Groupe</label>
            <select name="groupe_id" class="form-control" required>
                @foreach($groupes as $groupe)
                    <option value="{{ $groupe->id }}">{{ $groupe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Salle</label>
            <select name="salle_id" class="form-control" required>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Heure début</label>
            <input type="time" name="heure_debut" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Heure fin</label>
            <input type="time" name="heure_fin" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success mt-3">Créer la séance</button>
    </form>
</div>
@endsection