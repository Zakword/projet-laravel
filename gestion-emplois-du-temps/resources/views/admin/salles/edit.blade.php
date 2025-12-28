@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier la Salle</h1>

    <form action="{{ route('admin.salles.update', $salle) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Nom de la salle</label>
                    <input type="text" name="nom" class="form-control" value="{{ $salle->nom }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Capacité (personnes)</label>
                    <input type="number" name="capacite" min="1" class="form-control" value="{{ $salle->capacite }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Modifier</button>
        <a href="{{ route('admin.salles.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection